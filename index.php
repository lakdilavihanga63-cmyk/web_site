<?php
// index.php - Home Page (Main landing page of the website)
require_once 'includes/db.php';
include_once 'includes/header.php';
?>

<!-- Hero Section (Main banner with search bar) -->
<section class="hero">
    <h2>Explore the beauty of Sri Lanka</h2>
    <p>Discover breathtaking destinations and create unforgettable memories with GlobeTrek Adventures.</p>
    
    <!-- Search Form (Used to search for travel packages) -->
    <form action="packages.php" method="GET" class="search-container">
        <input type="text" name="search" placeholder="Where do you want to go? (e.g. Negombo, Sigiriya)" required>
        <button type="submit" class="btn-search">Search Packages</button>
    </form>
</section>

<!-- Featured Packages (Section to display top packages) -->
<section class="container">
    <div class="section-title">
        <h2>Featured Tour Packages</h2>
        <p>Handpicked adventures just for you</p>
    </div>

    <div class="package-grid">
        <?php
        // Fetch the first 4 packages from the database
        $query = "SELECT * FROM packages LIMIT 4";
        $result = $conn->query($query);

        if ($result && $result->num_rows > 0) {
            // Loop through each package record and display it
            while($row = $result->fetch_assoc()) {
                $image = $row['image'];

                echo '
                <div class="package-card">
                    <img src="images/' . $image . '" alt="' . $row['title'] . '" class="package-img">
                    <div class="package-content">
                        <h3>' . $row['title'] . '</h3>
                        <div class="pack-meta">
                            <span><i class="fas fa-map-marker-alt"></i> ' . $row['destination'] . '</span>
                            <span><i class="far fa-clock"></i> ' . $row['duration'] . '</span>
                        </div>
                        <span class="price">$' . number_format($row['price'], 2) . '</span>
                        <a href="package-details.php?id=' . $row['id'] . '" class="btn-view">View Details</a>
                    </div>
                </div>';
            }
        } else {
            echo '<p>No packages available at the moment.</p>';
        }
        ?>
    </div>
</section>

<!-- Why Choose Us (Company features/USP) -->
<section class="bg-white" style="background: white; padding: 4rem 0;">
    <div class="container text-center" style="text-align: center;">
        <div class="section-title">
            <h2>Why Choose GlobeTrek?</h2>
        </div>
        <div class="package-grid">
            <!-- Feature 1: Safety -->
            <div class="stat-card">
                <i class="fas fa-shield-alt fa-3x" style="color: var(--secondary-teal); margin-bottom: 1rem;"></i>
                <h4>Safe & Secure</h4>
                <p>Your safety is our priority. We partner with verified local guides and transport.</p>
            </div>
            <!-- Feature 2: Pricing -->
            <div class="stat-card">
                <i class="fas fa-tags fa-3x" style="color: var(--secondary-teal); margin-bottom: 1rem;"></i>
                <h4>Best Prices</h4>
                <p>High-quality travel experiences at the most competitive rates in Negombo.</p>
            </div>
            <!-- Feature 3: Support -->
            <div class="stat-card">
                <i class="fas fa-headset fa-3x" style="color: var(--secondary-teal); margin-bottom: 1rem;"></i>
                <h4>24/7 Support</h4>
                <p>Our team is always here to help you before, during, and after your trip.</p>
            </div>
        </div>
    </div>
</section>

<?php include_once 'includes/footer.php'; ?>
