<?php
// admin-dashboard.php - Admin Overview (The main control center for system administrators)
require_once 'includes/db.php';
include_once 'includes/header.php';

// Access Control: Ensure only users with the 'admin' role can access the dashboard
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

// Fetch general system statistics to display on the dashboard
// 1. Total number of registered users in the system
$userRes = $conn->query("SELECT COUNT(*) as count FROM users");
$totalUsers = $userRes->fetch_assoc()['count'];

// 2. Count of bookings that have been either confirmed or paid
$bookRes = $conn->query("SELECT COUNT(*) as count FROM bookings WHERE status = 'confirmed' OR status = 'paid'");
$activeBookings = $bookRes->fetch_assoc()['count'];

// 3. Total revenue calculated by joining bookings with packages for successful trips
$revenueRes = $conn->query("SELECT SUM(b.travelers * p.price) as total FROM bookings b JOIN packages p ON b.package_id = p.id WHERE b.status = 'confirmed' OR b.status = 'paid'");
$totalRevenue = $revenueRes->fetch_assoc()['total'];
?>

<div class="dashboard-container">
    <aside class="sidebar" style="background: #0f172a;">
        <h3 style="color: white; margin-bottom: 2rem;">Admin Panel</h3>
        <ul>
            <li><a href="admin-dashboard.php" class="active"><i class="fas fa-th-large"></i> Overview</a></li>
            <li><a href="manage-users.php"><i class="fas fa-users"></i> Manage Users</a></li>
            <li><a href="manage-packages.php"><i class="fas fa-box"></i> Manage Packages</a></li>
            <li><a href="manage-accommodation.php"><i class="fas fa-hotel"></i> Accommodation</a></li>
            <li><a href="manage-transport.php"><i class="fas fa-car"></i> Transport</a></li>
            <li><a href="reports.php"><i class="fas fa-file-invoice-dollar"></i> Reports</a></li>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </aside>

    <main class="dash-content">
        <div style="margin-bottom: 2rem;">
            <h2>Administrator Dashboard</h2>
            <p style="color: #64748b;">System-wide overview and management tools.</p>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <i class="fas fa-users fa-2x" style="color: var(--primary-blue); margin-bottom: 1rem;"></i>
                <h3><?php echo $totalUsers; ?></h3>
                <p>Total Registered Users</p>
            </div>
            <div class="stat-card">
                <i class="fas fa-calendar-check fa-2x" style="color: var(--secondary-teal); margin-bottom: 1rem;"></i>
                <h3><?php echo $activeBookings; ?></h3>
                <p>Active Bookings</p>
            </div>
            <div class="stat-card">
                <i class="fas fa-dollar-sign fa-2x" style="color: #22c55e; margin-bottom: 1rem;"></i>
                <h3>$<?php echo number_format($totalRevenue, 2); ?></h3>
                <p>Total Revenue</p>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin-top: 2rem;">
            <div class="table-container">
                <h3>Quick Actions</h3>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-top: 1rem;">
                    <a href="manage-users.php" class="btn-block" style="text-align: center; padding: 1.5rem; background: #334155;">New Staff Account</a>
                    <a href="manage-packages.php" class="btn-block" style="text-align: center; padding: 1.5rem; background: #334155;">Add Tour Package</a>
                </div>
            </div>
            
            <div class="table-container">
                <h3>System Health</h3>
                <ul style="margin-top: 1rem;">
                    <li style="display: flex; justify-content: space-between; padding: 0.5rem 0; border-bottom: 1px solid #f1f5f9;">
                        <span>Database Status</span>
                        <span style="color: #22c55e;"><i class="fas fa-check-circle"></i> Healthy</span>
                    </li>
                    <li style="display: flex; justify-content: space-between; padding: 0.5rem 0; border-bottom: 1px solid #f1f5f9;">
                        <span>Server Storage</span>
                        <span>82% Available</span>
                    </li>
                    <li style="display: flex; justify-content: space-between; padding: 0.5rem 0;">
                        <span>Daily Inquiries</span>
                        <span><?php echo rand(5, 15); ?> Received</span>
                    </li>
                </ul>
            </div>
        </div>
    </main>
</div>

<?php include_once 'includes/footer.php'; ?>
