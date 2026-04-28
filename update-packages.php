<?php
// update-packages.php - Staff Package Management (Interface for staff members to manage tour inventory)
require_once 'includes/db.php';
include_once 'includes/header.php';

// Access Control: Verify that the user is logged in as either Staff or an Administrator
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] !== 'staff' && $_SESSION['role'] !== 'admin')) {
    header('Location: login.php');
    exit;
}

// Fetch all tour packages from the database, sorted by the date they were created
$query = "SELECT * FROM packages ORDER BY created_at DESC";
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
                <li><a href="manage-bookings.php"><i class="fas fa-tasks"></i> Bookings</a></li>
                <li><a href="update-packages.php" class="active"><i class="fas fa-edit"></i> Packages</a></li>
                <li><a href="manage-accommodation.php"><i class="fas fa-hotel"></i> Accommodation</a></li>
                <li><a href="manage-transport.php"><i class="fas fa-car"></i> Transport</a></li>
                <li><a href="respond-inquiries.php"><i class="fas fa-envelope-open-text"></i> Inquiries</a></li>
            <?php endif; ?>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </aside>

    <main class="dash-content">
        <div style="margin-bottom: 2rem; display: flex; justify-content: space-between; align-items: center;">
            <div>
                <h2>Update Packages</h2>
                <p style="color: #64748b;">Manage tour inventory and pricing.</p>
            </div>
            <button class="btn-nav" style="border:none; cursor:pointer;" onclick="alert('Adding new packages is restricted to Administrators.')"><i class="fas fa-lock"></i> Add Package</button>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Package Info</th>
                        <th>Price</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($result->num_rows > 0): ?>
                        <?php while($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><img src="images/<?php echo $row['image']; ?>" style="width: 60px; height: 60px; border-radius: 5px; object-fit: cover;"></td>
                                <td>
                                    <strong><?php echo $row['title']; ?></strong><br>
                                    <small><?php echo $row['destination']; ?> | <?php echo $row['duration']; ?></small>
                                </td>
                                <td>$<?php echo number_format($row['price'], 2); ?></td>
                                <td><span class="badge badge-confirmed">Active</span></td>
                                <td>
                                    <a href="#" style="color: var(--primary-blue);" onclick="alert('Editing form for ' + '<?php echo $row['title']; ?>' + ' is under maintenance.')"><i class="fas fa-edit"></i> Edit Details</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" style="text-align: center;">No packages found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
</div>

<?php include_once 'includes/footer.php'; ?>
