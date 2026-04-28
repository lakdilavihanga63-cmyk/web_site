<?php
// manage-packages.php - Admin Package Management (System for administrators to manage tour offerings)
require_once 'includes/db.php';
include_once 'includes/header.php';

// Access Control: Restrict access to administrators only
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

// Fetch all available packages from the database, ordered by newest first
$query = "SELECT * FROM packages ORDER BY created_at DESC";
$result = $conn->query($query);
?>

<div class="dashboard-container">
    <aside class="sidebar" style="background: #0f172a;">
        <h3 style="color: white; margin-bottom: 2rem;">Admin Panel</h3>
        <ul>
            <li><a href="admin-dashboard.php"><i class="fas fa-th-large"></i> Overview</a></li>
            <li><a href="manage-users.php"><i class="fas fa-users"></i> Manage Users</a></li>
            <li><a href="manage-packages.php" class="active"><i class="fas fa-box"></i> Manage Packages</a></li>
            <li><a href="manage-accommodation.php"><i class="fas fa-hotel"></i> Accommodation</a></li>
            <li><a href="manage-transport.php"><i class="fas fa-car"></i> Transport</a></li>
            <li><a href="reports.php"><i class="fas fa-file-invoice-dollar"></i> Reports</a></li>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </aside>

    <main class="dash-content">
        <div style="margin-bottom: 2rem; display: flex; justify-content: space-between; align-items: center;">
            <div>
                <h2>Manage Tour Packages</h2>
                <p style="color: #64748b;">Add, update, or remove tour offerings.</p>
            </div>
            <button class="btn-nav" style="border:none; cursor:pointer;" onclick="alert('Feature coming soon: Add Package Modal')"><i class="fas fa-plus"></i> Add New Package</button>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Image</th>
                        <th>Title</th>
                        <th>Destination</th>
                        <th>Price</th>
                        <th>Duration</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($result->num_rows > 0): ?>
                        <?php while($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td>#<?php echo $row['id']; ?></td>
                                <td><img src="images/<?php echo $row['image']; ?>" style="width: 50px; height: 50px; border-radius: 5px; object-fit: cover;"></td>
                                <td><strong><?php echo $row['title']; ?></strong></td>
                                <td><?php echo $row['destination']; ?></td>
                                <td>$<?php echo number_format($row['price'], 2); ?></td>
                                <td><?php echo $row['duration']; ?></td>
                                <td>
                                    <a href="#" style="color: var(--primary-blue); margin-right: 10px;"><i class="fas fa-edit"></i></a>
                                    <a href="#" style="color: #ef4444;"><i class="fas fa-trash"></i></a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" style="text-align: center;">No packages found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
</div>

<?php include_once 'includes/footer.php'; ?>
