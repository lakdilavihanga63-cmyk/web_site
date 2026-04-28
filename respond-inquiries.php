<?php
// respond-inquiries.php - Staff Inquiry Management (Interface for staff to reply to customer questions)
require_once 'includes/db.php';
include_once 'includes/header.php';

// Access Control: Ensure only Staff or Administrators can respond to inquiries
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] !== 'staff' && $_SESSION['role'] !== 'admin')) {
    header('Location: login.php');
    exit;
}

// Handle Status Updates when a response is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['mark_responded'])) {
    $inq_id = (int)$_POST['inq_id'];
    $reply = $conn->real_escape_string($_POST['reply']);
    // Update the inquiry record with the staff's reply and change status to 'responded'
    $conn->query("UPDATE inquiries SET reply = '$reply', status = 'responded' WHERE id = $inq_id");
}

// Fetch all inquiries from the database, ordered by newest first
$query = "SELECT * FROM inquiries ORDER BY created_at DESC";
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
                <li><a href="update-packages.php"><i class="fas fa-edit"></i> Packages</a></li>
                <li><a href="manage-accommodation.php"><i class="fas fa-hotel"></i> Accommodation</a></li>
                <li><a href="manage-transport.php"><i class="fas fa-car"></i> Transport</a></li>
                <li><a href="respond-inquiries.php" class="active"><i class="fas fa-envelope-open-text"></i> Inquiries</a></li>
            <?php endif; ?>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </aside>

    <main class="dash-content">
        <div style="margin-bottom: 2rem;">
            <h2>Customer Inquiries</h2>
            <p style="color: #64748b;">Respond to questions and custom travel requests.</p>
        </div>

        <div style="display: grid; gap: 2rem;">
            <?php if($result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                    <div class="table-container" style="padding: 2rem; border-left: 5px solid <?php echo ($row['status'] == 'open') ? 'var(--accent-orange)' : 'var(--secondary-teal)'; ?>;">
                        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1rem;">
                            <div>
                                <strong>From: <?php echo $row['name'] ? $row['name'] : 'Registered User (ID: '.$row['user_id'].')'; ?></strong><br>
                                <small style="color: #64748b;"><?php echo $row['email']; ?> | Received on: <?php echo date('Y-m-d H:i', strtotime($row['created_at'])); ?></small>
                            </div>
                            <span class="badge badge-<?php echo ($row['status'] == 'open') ? 'pending' : 'confirmed'; ?>"><?php echo ucfirst($row['status']); ?></span>
                        </div>
                        
                        <div style="background: #f8fafc; padding: 1.5rem; border-radius: 5px; margin-bottom: 1.5rem;">
                            <p>"<?php echo htmlspecialchars($row['message']); ?>"</p>
                        </div>

                        <?php if($row['status'] == 'open'): ?>
                            <form method="POST">
                                <input type="hidden" name="inq_id" value="<?php echo $row['id']; ?>">
                                <div class="form-group">
                                    <label>Your Response</label>
                                    <textarea name="reply" rows="3" required placeholder="Type the response here..."></textarea>
                                </div>
                                <button type="submit" name="mark_responded" class="btn-block" style="display: inline-block; padding: 0.6rem 2rem; width: auto;">Send Response</button>
                            </form>
                        <?php else: ?>
                            <div style="border-top: 1px solid #e2e8f0; padding-top: 1rem;">
                                <strong>Staff Response:</strong>
                                <p style="color: #065f46; font-style: italic; margin-top: 0.5rem;"><?php echo $row['reply']; ?></p>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="table-container" style="text-align: center; padding: 3rem;">
                    <i class="fas fa-inbox fa-3x" style="color: #94a3b8; margin-bottom: 1rem;"></i>
                    <p>No inquiries found.</p>
                </div>
            <?php endif; ?>
        </div>
    </main>
</div>

<?php include_once 'includes/footer.php'; ?>
