<?php
// profile.php - User Profile (Displays information about the logged-in user)
require_once 'includes/db.php';
include_once 'includes/header.php';

// Access Control: Redirect to login if no user session is active
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Fetch the current user's profile information from the database
$user_id = $_SESSION['user_id'];
$query = "SELECT * FROM users WHERE id = $user_id";
$user = $conn->query($query)->fetch_assoc();
?>

<div class="dashboard-container">
    <aside class="sidebar">
        <h3 style="color: white; margin-bottom: 2rem;">Menu</h3>
        <ul>
            <?php if($_SESSION['role'] == 'customer'): ?>
                <li><a href="customer-dashboard.php"><i class="fas fa-home"></i> Home</a></li>
                <li><a href="my-bookings.php"><i class="fas fa-suitcase"></i> My Bookings</a></li>
            <?php elseif($_SESSION['role'] == 'staff'): ?>
                <li><a href="staff-dashboard.php"><i class="fas fa-chart-line"></i> Home</a></li>
            <?php else: ?>
                <li><a href="admin-dashboard.php"><i class="fas fa-th-large"></i> Home</a></li>
            <?php endif; ?>
            <li><a href="profile.php" class="active"><i class="fas fa-user"></i> My Profile</a></li>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </aside>

    <main class="dash-content">
        <div style="margin-bottom: 2rem;">
            <h2>My Profile</h2>
            <p style="color: #64748b;">Manage your personal account details.</p>
        </div>

        <div class="auth-form" style="max-width: 600px; margin: 0;">
            <div style="display: flex; align-items: center; gap: 2rem; margin-bottom: 2rem;">
                <div style="width: 100px; height: 100px; background: var(--gray-light); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 3rem; color: var(--primary-blue);">
                    <?php echo strtoupper(substr($user['name'], 0, 1)); ?>
                </div>
                <div>
                    <h3><?php echo $user['name']; ?></h3>
                    <p style="color: var(--secondary-teal); font-weight: 600;"><?php echo ucfirst($user['role']); ?></p>
                </div>
            </div>

            <form action="">
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" value="<?php echo $user['name']; ?>" readonly style="background: #f8fafc;">
                </div>
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" value="<?php echo $user['email']; ?>" readonly style="background: #f8fafc;">
                </div>
                <div class="form-group">
                    <label>Account Created On</label>
                    <input type="text" value="<?php echo date('F j, Y', strtotime($user['created_at'])); ?>" readonly style="background: #f8fafc;">
                </div>
                <!-- Editing would be a nice future step for the student -->
                <button type="button" class="btn-block" style="background: #94a3b8; cursor: not-allowed;" onclick="alert('Profile editing is not implemented in this version.')">Edit Profile (Coming Soon)</button>
            </form>
        </div>
    </main>
</div>

<?php include_once 'includes/footer.php'; ?>
