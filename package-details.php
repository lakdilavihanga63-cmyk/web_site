<?php
// package-details.php - Detailed Package View (Shows full information about a specific trip)
require_once 'includes/db.php';
include_once 'includes/header.php';

// Get the unique package ID from the URL parameter
$packageId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Fetch full details of the specific package from the database using a prepared statement
$query = "SELECT * FROM packages WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $packageId);
$stmt->execute();
$result = $stmt->get_result();
$package = $result->fetch_assoc();

// If the package ID is invalid or doesn't exist, redirect the user back to the main packages page
if (!$package) {
    header('Location: packages.php');
    exit;
}

// Use the image filename directly from the database
$image = $package['image'];
?>

<section class="container" style="margin-top: 2rem;">
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 3rem;">
        <div class="package-gallery">
            <img src="images/<?php echo $image; ?>" alt="<?php echo $package['title']; ?>" style="width: 100%; border-radius: 10px; box-shadow: var(--shadow);">
        </div>
        
        <div class="package-info">
            <h2 style="font-size: 2.5rem; margin-bottom: 1rem;"><?php echo $package['title']; ?></h2>
            <div class="pack-meta" style="font-size: 1.1rem; margin-bottom: 1.5rem;">
                <span style="margin-right: 2rem;"><i class="fas fa-map-marker-alt"></i> <?php echo $package['destination']; ?></span>
                <span><i class="far fa-clock"></i> <?php echo $package['duration']; ?></span>
            </div>
            
            <p style="font-size: 1.1rem; line-height: 1.8; color: #4b5563; margin-bottom: 2rem;">
                <?php echo nl2br($package['description']); ?>
            </p>
            
            <div style="background: var(--white); padding: 2rem; border-radius: 10px; box-shadow: var(--shadow);">
                <span class="price" style="font-size: 2rem; display: block; margin-bottom: 0.5rem;">$<?php echo number_format($package['price'], 2); ?></span>
                <p style="color: #64748b; margin-bottom: 1.5rem;">* Per person. Includes transport, guide, and entrance fees.</p>
                
                <a href="booking.php?package_id=<?php echo $package['id']; ?>" class="btn-block" style="text-align: center; display: block;">Book This Adventure</a>
            </div>
        </div>
    </div>
</section>

<!-- Additional Details Tabs (Simplified) -->
<section class="container" style="margin-top: 4rem;">
    <div class="table-container">
        <h3>What's Included?</h3>
        <ul style="margin-top: 1rem; columns: 2;">
            <li><i class="fas fa-check" style="color: var(--secondary-teal);"></i> Professional Tour Guide</li>
            <li><i class="fas fa-check" style="color: var(--secondary-teal);"></i> AC Transport</li>
            <li><i class="fas fa-check" style="color: var(--secondary-teal);"></i> Bottled Water & Snacks</li>
            <li><i class="fas fa-check" style="color: var(--secondary-teal);"></i> Entrance Fees</li>
            <li><i class="fas fa-check" style="color: var(--secondary-teal);"></i> Insurance Coverage</li>
            <li><i class="fas fa-check" style="color: var(--secondary-teal);"></i> 24/7 On-trip Support</li>
        </ul>
    </div>
</section>

<?php include_once 'includes/footer.php'; ?>
