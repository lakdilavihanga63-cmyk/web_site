<?php
// manage-accommodation.php - Staff/Admin Accommodation Management (Interface to coordinate with hotel partners)
require_once 'includes/db.php';
include_once 'includes/header.php';

// Access Control: Ensure only Staff or Administrators can manage accommodation data
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] !== 'staff' && $_SESSION['role'] !== 'admin')) {
    header('Location: login.php');
    exit;
}

// Handle Delete request for an accommodation entry
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM accommodation WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    // Refresh the page after deletion
    header("Location: manage-accommodation.php");
    exit;
}

// Fetch all accommodation records, ordered by newest entries first
$query = "SELECT * FROM accommodation ORDER BY created_at DESC";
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
                <li><a href="manage-accommodation.php" class="active"><i class="fas fa-hotel"></i> Accommodation</a></li>
                <li><a href="manage-transport.php"><i class="fas fa-car"></i> Transport</a></li>
                <li><a href="reports.php"><i class="fas fa-file-invoice-dollar"></i> Reports</a></li>
            <?php else: ?>
                <li><a href="staff-dashboard.php"><i class="fas fa-chart-line"></i> Dashboard</a></li>
                <li><a href="manage-bookings.php"><i class="fas fa-tasks"></i> Bookings</a></li>
                <li><a href="update-packages.php"><i class="fas fa-edit"></i> Packages</a></li>
                <li><a href="manage-accommodation.php" class="active"><i class="fas fa-hotel"></i> Accommodation</a></li>
                <li><a href="manage-transport.php"><i class="fas fa-car"></i> Transport</a></li>
                <li><a href="respond-inquiries.php"><i class="fas fa-envelope-open-text"></i> Inquiries</a></li>
            <?php endif; ?>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </aside>

    <main class="dash-content">
        <div style="margin-bottom: 2rem; display: flex; justify-content: space-between; align-items: center;">
            <div>
                <h2>Manage Accommodation</h2>
                <p style="color: #64748b;">Coordinate with hotel partners and update room details.</p>
            </div>
            <button class="btn-nav" style="border:none; cursor:pointer;" onclick="alert('Feature coming soon: Add Accommodation Modal')"><i class="fas fa-plus"></i> Add Hotel</button>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Hotel Name</th>
                        <th>Type</th>
                        <th>Price Range</th>
                        <th>Facilities</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($result->num_rows > 0): ?>
                        <?php while($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td>#ACC-<?php echo $row['id']; ?></td>
                                <td><strong><?php echo $row['name']; ?></strong></td>
                                <td><span class="badge" style="background: #f1f5f9; color: var(--primary-blue);"><?php echo $row['type']; ?></span></td>
                                <td><?php echo $row['price_range']; ?></td>
                                <td style="font-size: 0.85rem; color: #64748b;"><?php echo $row['facilities']; ?></td>
                                <td>
                                    <a href="#" style="color: var(--primary-blue); margin-right: 10px;"><i class="fas fa-edit"></i></a>
                                    <a href="manage-accommodation.php?delete=<?php echo $row['id']; ?>" style="color: #ef4444;" onclick="return confirm('Are you sure?')"><i class="fas fa-trash"></i></a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" style="text-align: center;">No accommodation records found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
</div>

<?php include_once 'includes/footer.php'; ?>
