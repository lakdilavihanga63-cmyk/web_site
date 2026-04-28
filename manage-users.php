<?php
// manage-users.php - Admin User Management (Page for administrators to oversee all registered accounts)
require_once 'includes/db.php';
include_once 'includes/header.php';

// Access Control: Verify that only administrators can access this user management interface
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

// Handle User Deletion request if the delete parameter is present in the URL
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    // Delete the user record, ensuring that administrators cannot delete themselves
    $conn->query("DELETE FROM users WHERE id = $id AND role != 'admin'");
}

// Fetch all user records, sorted by role (admins first) and then by registration date
$query = "SELECT * FROM users ORDER BY role DESC, created_at DESC";
$result = $conn->query($query);
?>

<div class="dashboard-container">
    <aside class="sidebar" style="background: #0f172a;">
        <h3 style="color: white; margin-bottom: 2rem;">Admin Panel</h3>
        <ul>
            <li><a href="admin-dashboard.php"><i class="fas fa-th-large"></i> Overview</a></li>
            <li><a href="manage-users.php" class="active"><i class="fas fa-users"></i> Manage Users</a></li>
            <li><a href="manage-packages.php"><i class="fas fa-box"></i> Manage Packages</a></li>
            <li><a href="reports.php"><i class="fas fa-file-invoice-dollar"></i> Reports</a></li>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </aside>

    <main class="dash-content">
        <div style="margin-bottom: 2rem; display: flex; justify-content: space-between; align-items: center;">
            <div>
                <h2>Manage Users</h2>
                <p style="color: #64748b;">View and manage all system accounts.</p>
            </div>
            <!-- Staff creation could go here in a full app -->
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Joined On</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($result->num_rows > 0): ?>
                        <?php while($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td>#<?php echo $row['id']; ?></td>
                                <td><strong><?php echo $row['name']; ?></strong></td>
                                <td><?php echo $row['email']; ?></td>
                                <td><span class="badge" style="background: #f1f5f9; color: var(--primary-blue);"><?php echo ucfirst($row['role']); ?></span></td>
                                <td><?php echo date('Y-m-d', strtotime($row['created_at'])); ?></td>
                                <td>
                                    <?php if($row['role'] !== 'admin'): ?>
                                        <a href="manage-users.php?delete=<?php echo $row['id']; ?>" 
                                           onclick="return confirm('Are you sure you want to delete this user?')"
                                           style="color: #ef4444;"><i class="fas fa-trash"></i></a>
                                    <?php else: ?>
                                        <small style="color: #94a3b8;">Protected</small>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" style="text-align: center;">No users found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
</div>

<?php include_once 'includes/footer.php'; ?>
