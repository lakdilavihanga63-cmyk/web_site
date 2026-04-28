<?php
// my-bookings.php - All Bookings for Customer (Displays the logged-in customer's booking history)
require_once 'includes/db.php';
include_once 'includes/header.php';

// Access Control: Verify the user is logged in and has the 'customer' role
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

// Retrieve all booking records for the current user, joined with package titles and prices
$query = "SELECT b.*, p.title, p.price FROM bookings b 
          JOIN packages p ON b.package_id = p.id 
          WHERE b.user_id = $user_id 
          ORDER BY b.created_at DESC";
$result = $conn->query($query);
?>

<div class="dashboard-container">
    <aside class="sidebar">
        <h3 style="color: white; margin-bottom: 2rem;">Menu</h3>
        <ul>
            <li><a href="customer-dashboard.php"><i class="fas fa-home"></i> Home</a></li>
            <li><a href="my-bookings.php" class="active"><i class="fas fa-suitcase"></i> My Bookings</a></li>
            <li><a href="inquiry.php"><i class="fas fa-question-circle"></i> New Inquiry</a></li>
            <li><a href="profile.php"><i class="fas fa-user"></i> My Profile</a></li>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </aside>

    <main class="dash-content">
        <div style="margin-bottom: 2rem;">
            <h2>My Bookings</h2>
            <p style="color: #64748b;">View and manage your travel history.</p>
        </div>

        <?php if(isset($_GET['success'])): ?>
            <div style="background: #dcfce7; color: #166534; padding: 1rem; border-radius: 8px; margin-bottom: 2rem; display: flex; align-items: center; gap: 0.5rem;">
                <i class="fas fa-check-circle"></i>
                <span>Payment successful! Your booking is now being processed.</span>
            </div>
        <?php endif; ?>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Booking ID</th>
                        <th>Package</th>
                        <th>Travel Date</th>
                        <th>Travelers</th>
                        <th>Total Price</th>
                        <th>Status</th>
                        <th>Booked On</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($result->num_rows > 0): ?>
                        <?php while($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td>#GT-<?php echo $row['id']; ?></td>
                                <td><?php echo $row['title']; ?></td>
                                <td><?php echo $row['booking_date']; ?></td>
                                <td><?php echo $row['travelers']; ?></td>
                                <td>$<?php echo number_format($row['travelers'] * $row['price'], 2); ?></td>
                                <td><span class="badge badge-<?php echo $row['status']; ?>"><?php echo ucfirst($row['status']); ?></span></td>
                                <td><?php echo date('Y-m-d', strtotime($row['created_at'])); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" style="text-align: center;">No bookings found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
</div>

<?php include_once 'includes/footer.php'; ?>
