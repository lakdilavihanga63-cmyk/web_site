<?php
// packages.php - Tour Packages Listing (This page displays all available travel packages)
require_once 'includes/db.php';
include_once 'includes/header.php';

// Handle search query if the user used the search bar
$searchTerm = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';
$query = "SELECT * FROM packages";

// Filter results if a search term is provided
if (!empty($searchTerm)) {
    $query .= " WHERE title LIKE '%$searchTerm%' OR destination LIKE '%$searchTerm%'";
}

// Execute query to get packages
$result = $conn->query($query);
?>

<section class="container">
    <div class="section-title">
        <h2>Our Tour Packages</h2>
        <?php if (!empty($searchTerm)): ?>
            <p>Showing results for: "<?php echo htmlspecialchars($searchTerm); ?>"</p>
        <?php else: ?>
            <p>Explore the best of Sri Lanka with our curated tours</p>
        <?php endif; ?>
    </div>

    <div class="package-grid">
        <?php
        if ($result && $result->num_rows > 0) {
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
            echo '<div style="text-align:center; grid-column: 1/-1; padding: 2rem;">
                    <h3>No packages found matching your criteria.</h3>
                    <a href="packages.php" class="btn-nav" style="display:inline-block; margin-top:1rem;">View All Packages</a>
                  </div>';
        }
        ?>
    </div>
</section>

<?php include_once 'includes/footer.php'; ?>
