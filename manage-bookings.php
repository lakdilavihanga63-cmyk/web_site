<?php
// manage-bookings.php - Staff Booking Management (System to confirm or cancel customer bookings)
require_once 'includes/db.php';
include_once 'includes/header.php';

// Access Control: Ensure only Staff or Admin can access this page
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] !== 'staff' && $_SESSION['role'] !== 'admin')) {
    header('Location: login.php');
    exit;
}

// Logic to handle status updates when Confirm or Cancel buttons are clicked
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $booking_id = (int)$_POST['booking_id'];
    $new_status = '';
    
    // Check which button was clicked
    if (isset($_POST['confirm'])) {
        $new_status = 'confirmed';
    } elseif (isset($_POST['cancel'])) {
        $new_status = 'cancelled';
    }

    // Execute the update if a new status was determined
    if (!empty($new_status)) {
        $stmt = $conn->prepare("UPDATE bookings SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $new_status, $booking_id);
        $stmt->execute();
    }
}

// Fetch all bookings from the database to display in the management table
$query = "SELECT b.*, p.title, u.name as customer_name, u.email as customer_email FROM bookings b 
          JOIN packages p ON b.package_id = p.id 
          JOIN users u ON b.user_id = u.id
          ORDER BY b.created_at DESC";
$result = $conn->query($query);
?>

<div class="dashboard-container">
    <aside class="sidebar" style="background: <?php echo ($_SESSION['role'] == 'admin') ? '#0f172a' : '#1e293b'; ?>;">
        <h3 style="color: white; margin-bottom: 2rem;"><?php echo ucfirst($_SESSION['role']); ?> Panel</h3>
        <ul>
            <?php if($_SESSION['role'] == 'admin'): ?>
                <li><a href="admin-dashboard.php"><i class="fas fa-th-large"></i> Overview</a></li>
                <li><a href="manage-users.php"><i class="fas fa-users"></i> Manage Users</a></li>
                <li><a href="manage-packages.php"><i class="fas fa-box"></i> Manage Packages</a></li>
                <li><a href="manage-accommodation.php"><i class="fas fa-hotel"></i> Accommodation</a></li>
                <li><a href="manage-transport.php"><i class="fas fa-car"></i> Transport</a></li>
                <li><a href="reports.php"><i class="fas fa-file-invoice-dollar"></i> Reports</a></li>
            <?php else: ?>
                <li><a href="staff-dashboard.php"><i class="fas fa-chart-line"></i> Dashboard</a></li>
                <li><a href="manage-bookings.php" class="active"><i class="fas fa-tasks"></i> Bookings</a></li>
                <li><a href="update-packages.php"><i class="fas fa-edit"></i> Packages</a></li>
                <li><a href="manage-accommodation.php"><i class="fas fa-hotel"></i> Accommodation</a></li>
                <li><a href="manage-transport.php"><i class="fas fa-car"></i> Transport</a></li>
                <li><a href="respond-inquiries.php"><i class="fas fa-envelope-open-text"></i> Inquiries</a></li>
            <?php endif; ?>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </aside>

    <main class="dash-content">
        <div style="margin-bottom: 2rem;">
            <h2>Manage Bookings</h2>
            <p style="color: #64748b;">Process customer trip requests and update their status.</p>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Customer</th>
                        <th>Package</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($result->num_rows > 0): ?>
                        <?php while($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td>#GT-<?php echo $row['id']; ?></td>
                                <td>
                                    <strong><?php echo $row['customer_name']; ?></strong><br>
                                    <small><?php echo $row['customer_email']; ?></small>
                                </td>
                                <td><?php echo $row['title']; ?></td>
                                <td><?php echo $row['booking_date']; ?></td>
                                <td><span class="badge badge-<?php echo $row['status']; ?>"><?php echo ucfirst($row['status']); ?></span></td>
                                <td>
                                    <?php if($row['status'] == 'pending'): ?>
                                        <form method="POST" style="display:inline;">
                                            <input type="hidden" name="booking_id" value="<?php echo $row['id']; ?>">
                                            <button type="submit" name="confirm" class="badge badge-confirmed" style="border:none; cursor:pointer;">Confirm</button>
                                            <button type="submit" name="cancel" class="badge badge-cancelled" style="border:none; cursor:pointer;">Cancel</button>
                                        </form>
                                    <?php else: ?>
                                        <span style="color: #94a3b8; font-size: 0.8rem;">No actions</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" style="text-align: center;">No bookings found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
</div>

<?php include_once 'includes/footer.php'; ?>
