<?php
// inquiry.php - Contact / Inquiry Form
require_once 'includes/db.php';
include_once 'includes/header.php';

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['send_inquiry'])) {
    $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : NULL;
    $name = isset($_POST['name']) ? $conn->real_escape_string($_POST['name']) : '';
    $email = isset($_POST['email']) ? $conn->real_escape_string($_POST['email']) : '';
    $message = $conn->real_escape_string($_POST['message']);

    if (empty($message)) {
        $error = "Message cannot be empty.";
    } else {
        $query = "INSERT INTO inquiries (user_id, name, email, message, status) VALUES (?, ?, ?, ?, 'open')";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("isss", $user_id, $name, $email, $message);
        
        if ($stmt->execute()) {
            $success = "Your inquiry has been sent! We will get back to you soon.";
        } else {
            $error = "Failed to send inquiry.";
        }
    }
}
?>

<section class="container">
    <div style="max-width: 600px; margin: 3rem auto;">
        <div class="auth-form" style="max-width: 100%;">
            <h2 style="text-align: center; margin-bottom: 2rem;">Send us an Inquiry</h2>
            
            <?php if($success): ?>
                <div style="background: #d1fae5; color: #065f46; padding: 1rem; border-radius: 5px; margin-bottom: 1.5rem;">
                    <?php echo $success; ?>
                </div>
            <?php endif; ?>

            <form action="inquiry.php" method="POST">
                <?php if(!isset($_SESSION['user_id'])): ?>
                    <div class="form-group">
                        <label>Your Name</label>
                        <input type="text" name="name" required placeholder="John Doe">
                    </div>
                    <div class="form-group">
                        <label>Your Email</label>
                        <input type="email" name="email" required placeholder="john@example.com">
                    </div>
                <?php else: ?>
                    <p style="margin-bottom: 1.5rem; color: #64748b;">Logged in as: <strong><?php echo $_SESSION['name']; ?></strong></p>
                <?php endif; ?>

                <div class="form-group">
                    <label>How can we help you?</label>
                    <textarea name="message" rows="5" required placeholder="Type your question or request a custom tour..."></textarea>
                </div>

                <button type="submit" name="send_inquiry" class="btn-block">Send Inquiry</button>
            </form>
        </div>
    </div>
</section>

<?php include_once 'includes/footer.php'; ?>
