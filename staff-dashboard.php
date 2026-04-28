<?php
// staff-dashboard.php - Staff Overview (Main panel for staff to manage operations)
require_once 'includes/db.php';
include_once 'includes/header.php';

// Access Control: Ensure only users with the 'staff' role can access this page
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'staff') {
    header('Location: login.php');
    exit;
}

// Fetch operational statistics for the dashboard
// 1. Count of bookings that are still pending
$pendingBookRes = $conn->query("SELECT COUNT(*) as count FROM bookings WHERE status = 'pending'");
$pendingBookings = $pendingBookRes->fetch_assoc()['count'];

// 2. Count of inquiries that haven't been responded to yet
$openInqRes = $conn->query("SELECT COUNT(*) as count FROM inquiries WHERE status = 'open'");
$openInquiries = $openInqRes->fetch_assoc()['count'];

// 3. Total number of tour packages in the system
$packageRes = $conn->query("SELECT COUNT(*) as count FROM packages");
$totalPackages = $packageRes->fetch_assoc()['count'];

// Fetch the 5 most recent pending bookings to show in the summary table
$recentPendingQuery = "SELECT b.*, p.title, u.name as customer_name FROM bookings b 
                       JOIN packages p ON b.package_id = p.id 
                       JOIN users u ON b.user_id = u.id
                       WHERE b.status = 'pending' 
                       ORDER BY b.created_at DESC LIMIT 5";
$recentPending = $conn->query($recentPendingQuery);
?>

<div class="dashboard-container">
    <aside class="sidebar" style="background: #1e293b;">
        <h3 style="color: white; margin-bottom: 2rem;">Staff Portal</h3>
        <ul>
            <li><a href="staff-dashboard.php" class="active"><i class="fas fa-chart-line"></i> Dashboard</a></li>
            <li><a href="manage-bookings.php"><i class="fas fa-tasks"></i> Bookings</a></li>
            <li><a href="update-packages.php"><i class="fas fa-edit"></i> Packages</a></li>
            <li><a href="manage-accommodation.php"><i class="fas fa-hotel"></i> Accommodation</a></li>
            <li><a href="manage-transport.php"><i class="fas fa-car"></i> Transport</a></li>
            <li><a href="respond-inquiries.php"><i class="fas fa-envelope-open-text"></i> Inquiries</a></li>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </aside>

    <main class="dash-content">
        <div style="margin-bottom: 2rem;">
            <h2>Staff Dashboard</h2>
            <p style="color: #64748b;">Manage bookings, packages, and customer inquiries.</p>
        </div>

        <div class="stats-grid">
            <div class="stat-card" style="border-top: 4px solid var(--accent-orange);">
                <h3 style="color: var(--accent-orange);"><?php echo $pendingBookings; ?></h3>
                <p>Pending Bookings</p>
            </div>
            <div class="stat-card" style="border-top: 4px solid var(--secondary-teal);">
                <h3 style="color: var(--secondary-teal);"><?php echo $openInquiries; ?></h3>
                <p>New Inquiries</p>
            </div>
            <div class="stat-card" style="border-top: 4px solid var(--primary-blue);">
                <h3><?php echo $totalPackages; ?></h3>
                <p>Total Packages</p>
            </div>
        </div>

        <div class="table-container">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                <h3>Bookings Awaiting Confirmation</h3>
                <a href="manage-bookings.php" style="color: var(--secondary-teal); font-size: 0.9rem;">View All</a>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Customer</th>
                        <th>Package</th>
                        <th>Date</th>
                        <th>Travelers</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($recentPending->num_rows > 0): ?>
                        <?php while($row = $recentPending->fetch_assoc()): ?>
                            <tr>
                                <td>#GT-<?php echo $row['id']; ?></td>
                                <td><?php echo $row['customer_name']; ?></td>
                                <td><?php echo $row['title']; ?></td>
                                <td><?php echo $row['booking_date']; ?></td>
                                <td><?php echo $row['travelers']; ?></td>
                                <td>
                                    <form action="manage-bookings.php" method="POST" style="display:inline;">
                                        <input type="hidden" name="booking_id" value="<?php echo $row['id']; ?>">
                                        <button type="submit" name="confirm" style="background:none; border:none; color:#22c55e; cursor:pointer;" title="Confirm"><i class="fas fa-check-circle"></i></button>
                                    </form>
                                    <form action="manage-bookings.php" method="POST" style="display:inline; margin-left: 10px;">
                                        <input type="hidden" name="booking_id" value="<?php echo $row['id']; ?>">
                                        <button type="submit" name="cancel" style="background:none; border:none; color:#ef4444; cursor:pointer;" title="Cancel"><i class="fas fa-times-circle"></i></button>
                                    </form>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" style="text-align: center;">No pending bookings. Good job!</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
</div>

<?php include_once 'includes/footer.php'; ?>
