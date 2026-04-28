<?php
// payment.php - Mock Payment Page (Page to simulate payment process)
require_once 'includes/db.php';
include_once 'includes/header.php';

// Redirect to login if the user is not logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Get the booking ID from the URL
$booking_id = isset($_GET['booking_id']) ? (int)$_GET['booking_id'] : 0;

// Fetch booking and package details from the database
$query = "SELECT b.*, p.title, p.price FROM bookings b 
          JOIN packages p ON b.package_id = p.id 
          WHERE b.id = ? AND b.user_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("ii", $booking_id, $_SESSION['user_id']);
$stmt->execute();
$booking = $stmt->get_result()->fetch_assoc();

// If the booking doesn't exist or doesn't belong to the user, redirect
if (!$booking) {
    header('Location: my-bookings.php');
    exit;
}

// Calculate the total amount to be paid
$total_amount = $booking['travelers'] * $booking['price'];

// Process the payment when the "Pay Now" button is clicked
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['pay_now'])) {
    /**
     * Use a database transaction to ensure data integrity.
     * Two things happen here:
     * 1. Update the booking status to 'paid'.
     * 2. Insert a record into the payments table.
     */
    $conn->begin_transaction();
    try {
        // 1. Update the booking status
        $updateQuery = "UPDATE bookings SET status = 'paid' WHERE id = ?";
        $updateStmt = $conn->prepare($updateQuery);
        $updateStmt->bind_param("i", $booking_id);
        $updateStmt->execute();

        // 2. Insert the payment record
        $paymentQuery = "INSERT INTO payments (booking_id, amount, payment_method) VALUES (?, ?, 'Card')";
        $paymentStmt = $conn->prepare($paymentQuery);
        $paymentStmt->bind_param("id", $booking_id, $total_amount);
        $paymentStmt->execute();

        // If both operations are successful, commit the changes to the database
        $conn->commit();
        header("Location: my-bookings.php?success=1");
        exit;
    } catch (Exception $e) {
        // If anything goes wrong, undo (rollback) all changes
        $conn->rollback();
        $error = "Payment failed: " . $e->getMessage();
    }
}
?>

<section class="container">
    <div style="max-width: 800px; margin: 2rem auto; display: grid; grid-template-columns: 1fr 300px; gap: 2rem;">
        
        <!-- Payment Details Form -->
        <div class="auth-form" style="max-width: 100%; margin: 0;">
            <h3>Secure Payment</h3>
            <p style="font-size: 0.9rem; color: #64748b; margin-bottom: 1.5rem;">Card details are not saved. This is a demo payment page.</p>
            
            <form action="payment.php?booking_id=<?php echo $booking_id; ?>" method="POST">
                <div class="form-group">
                    <label>Cardholder Name</label>
                    <input type="text" placeholder="John Doe" required>
                </div>
                <div class="form-group">
                    <label>Card Number</label>
                    <input type="text" placeholder="0000 0000 0000 0000" required>
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label>Expiry Date</label>
                        <input type="text" placeholder="MM/YY" required>
                    </div>
                    <div class="form-group">
                        <label>CVV</label>
                        <input type="password" placeholder="123" required>
                    </div>
                </div>
                
                <div style="display: flex; align-items: center; gap: 1rem; margin-top: 1rem; font-size: 0.8rem; color: #64748b;">
                    <i class="fas fa-lock" style="color: #22c55e;"></i>
                    SSL Encrypted & Secure Payment
                </div>
                
                <button type="submit" name="pay_now" class="btn-block" style="margin-top: 2rem; background: var(--secondary-teal);">Confirm Payment of $<?php echo number_format($total_amount, 2); ?></button>
            </form>
        </div>

        <!-- Summary (Brief overview of the booking) -->
        <div style="background: var(--white); padding: 1.5rem; border-radius: 10px; box-shadow: var(--shadow); height: fit-content;">
            <h4>Booking Summary</h4>
            <hr style="margin: 1rem 0; opacity: 0.1;">
            <div style="font-size: 0.9rem;">
                <p><strong>Package:</strong><br><?php echo $booking['title']; ?></p>
                <div style="display: flex; justify-content: space-between; margin-top: 1rem;">
                    <span>Travelers:</span>
                    <span>x<?php echo $booking['travelers']; ?></span>
                </div>
                <div style="display: flex; justify-content: space-between; margin-top: 0.5rem;">
                    <span>Date:</span>
                    <span><?php echo $booking['booking_date']; ?></span>
                </div>
                <hr style="margin: 1rem 0; opacity: 0.1;">
                <div style="display: flex; justify-content: space-between; font-size: 1.1rem; font-weight: 700; color: var(--primary-blue);">
                    <span>Total:</span>
                    <span>$<?php echo number_format($total_amount, 2); ?></span>
                </div>
            </div>
        </div>

    </div>
</section>

<?php include_once 'includes/footer.php'; ?>
