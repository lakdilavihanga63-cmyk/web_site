<?php
// customer-dashboard.php - Customer Overview (Main panel for logged-in customers)
require_once 'includes/db.php';
include_once 'includes/header.php';

// Access Control: Check if the logged-in user is a customer
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch account statistics to display on the dashboard
// 1. Total number of bookings made by this user
$bookRes = $conn->query("SELECT COUNT(*) as count FROM bookings WHERE user_id = $user_id");
$bookCount = $bookRes->fetch_assoc()['count'];

// 2. Count of currently open inquiries
$inqRes = $conn->query("SELECT COUNT(*) as count FROM inquiries WHERE user_id = $user_id AND status = 'open'");
$inqCount = $inqRes->fetch_assoc()['count'];

// Fetch the 3 most recent bookings for the summary table
$recentBookQuery = "SELECT b.*, p.title FROM bookings b 
                    JOIN packages p ON b.package_id = p.id 
                    WHERE b.user_id = $user_id 
                    ORDER BY b.created_at DESC LIMIT 3";
$recentBookings = $conn->query($recentBookQuery);
?>

<div class="dashboard-container">
    <!-- Sidebar (Left-side navigation menu) -->
    <aside class="sidebar">
        <h3 style="color: white; margin-bottom: 2rem;">Menu</h3>
        <ul>
            <li><a href="customer-dashboard.php" class="active"><i class="fas fa-home"></i> Home</a></li>
            <li><a href="my-bookings.php"><i class="fas fa-suitcase"></i> My Bookings</a></li>
            <li><a href="inquiry.php"><i class="fas fa-question-circle"></i> New Inquiry</a></li>
            <li><a href="profile.php"><i class="fas fa-user"></i> My Profile</a></li>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </aside>

    <!-- Main Content Area -->
    <main class="dash-content">
        <div style="margin-bottom: 2rem;">
            <h2>Welcome, <?php echo $_SESSION['name']; ?>!</h2>
            <p style="color: #64748b;">Here is an overview of your travel activities.</p>
        </div>

        <!-- Summary Cards (Quick stat overview) -->
        <div class="stats-grid">
            <div class="stat-card">
                <h3><?php echo $bookCount; ?></h3>
                <p>Total Bookings</p>
            </div>
            <div class="stat-card">
                <h3><?php echo $inqCount; ?></h3>
                <p>Open Inquiries</p>
            </div>
            <div class="stat-card">
                <h3 style="color: var(--secondary-teal);">Gold</h3>
                <p>Membership Level</p>
            </div>
        </div>

        <!-- Recent Bookings Table -->
        <div class="table-container">
            <h3>Recent Bookings</h3>
            <table>
                <thead>
                    <tr>
                        <th>Package</th>
                        <th>Trip Date</th>
                        <th>Travelers</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($recentBookings->num_rows > 0): ?>
                        <?php while($row = $recentBookings->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $row['title']; ?></td>
                                <td><?php echo $row['booking_date']; ?></td>
                                <td><?php echo $row['travelers']; ?></td>
                                <td><span class="badge badge-<?php echo $row['status']; ?>"><?php echo ucfirst($row['status']); ?></span></td>
                                <td><a href="payment.php?booking_id=<?php echo $row['id']; ?>" style="color: var(--secondary-teal); font-size: 0.9rem;">View Details</a></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" style="text-align: center;">You have no bookings yet. <a href="packages.php" style="color: var(--secondary-teal);">Explore Packages</a></td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
</div>

<?php include_once 'includes/footer.php'; ?>
