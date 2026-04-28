<?php
// booking.php - Place a Booking (Page to book a tour package)
require_once 'includes/db.php';
include_once 'includes/header.php';

// Redirect to login if the user is not logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$error = '';
$success = '';

// Get package ID from the URL
$package_id = isset($_GET['package_id']) ? (int)$_GET['package_id'] : 0;

// Fetch package details from the database to display in the form
$stmt = $conn->prepare("SELECT * FROM packages WHERE id = ?");
$stmt->bind_param("i", $package_id);
$stmt->execute();
$package = $stmt->get_result()->fetch_assoc();

// If no package is found, redirect back to packages list
if (!$package) {
    header('Location: packages.php');
    exit;
}

// Logic to handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['place_booking'])) {
    $user_id = $_SESSION['user_id'];
    $booking_date = $_POST['booking_date'];
    $travelers = (int)$_POST['travelers'];
    $notes = $conn->real_escape_string($_POST['notes']);

    // Data validation
    if (empty($booking_date) || $travelers <= 0) {
        $error = "Please provide a valid date and number of travelers.";
    } else {
        // Insert the booking record into the database
        $query = "INSERT INTO bookings (user_id, package_id, booking_date, travelers, notes, status) 
                  VALUES (?, ?, ?, ?, ?, 'pending')";
        $stmt = $conn->prepare($query);
        // Correct types: user_id (i), package_id (i), booking_date (s), travelers (i), notes (s)
        $stmt->bind_param("iisis", $user_id, $package_id, $booking_date, $travelers, $notes);
        
        if ($stmt->execute()) {
            // Get the newly created booking ID and redirect to payment
            $booking_id = $conn->insert_id;
            header("Location: payment.php?booking_id=$booking_id");
            exit;
        } else {
            // Detailed error for student to see what's wrong during development
            $error = "Failed to place booking: " . $conn->error;
        }
    }
}
?>

<section class="container">
    <div style="max-width: 700px; margin: 2rem auto;">
        <div class="auth-form" style="max-width: 100%;">
            <h2 style="margin-bottom: 1rem;">Book Your Trip: <?php echo $package['title']; ?></h2>
            <p style="color: #64748b; margin-bottom: 2rem;">Fill in the details below to secure your spot.</p>

            <?php if($error): ?>
                <div style="background: #fee2e2; color: #991b1b; padding: 1rem; border-radius: 5px; margin-bottom: 1.5rem;">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <form action="booking.php?package_id=<?php echo $package_id; ?>" method="POST">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label>Preferred Travel Date</label>
                        <input type="date" name="booking_date" required min="<?php echo date('Y-m-d'); ?>">
                    </div>
                    <div class="form-group">
                        <label>Number of Travelers</label>
                        <input type="number" name="travelers" required min="1" value="1">
                    </div>
                </div>

                <div class="form-group">
                    <label>Special Requirements / Notes</label>
                    <textarea name="notes" rows="4" placeholder="Dietary needs, pickup location, etc."></textarea>
                </div>

                <div style="background: #f8fafc; padding: 1rem; border-radius: 5px; margin-bottom: 1.5rem;">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                        <span>Price per person:</span>
                        <span>$<?php echo number_format($package['price'], 2); ?></span>
                    </div>
                    <div style="display: flex; justify-content: space-between; font-weight: 700; color: var(--primary-blue);">
                        <span>Total Estimate:</span>
                        <span id="totalPrice">$<?php echo number_format($package['price'], 2); ?></span>
                    </div>
                </div>

                <button type="submit" name="place_booking" class="btn-block">Proceed to Payment</button>
            </form>
        </div>
    </div>
</section>

<script>
/**
 * JavaScript used to live update the Total Price.
 * This runs whenever the number of travelers is changed.
 */
const travelerInput = document.querySelector('input[name="travelers"]');
const pricePerPerson = <?php echo $package['price']; ?>;
const totalPriceDisplay = document.getElementById('totalPrice');

travelerInput.addEventListener('input', (e) => {
    const count = parseInt(e.target.value) || 0;
    const total = (count * pricePerPerson).toFixed(2);
    totalPriceDisplay.innerText = '$' + total;
});
</script>

<?php include_once 'includes/footer.php'; ?>
