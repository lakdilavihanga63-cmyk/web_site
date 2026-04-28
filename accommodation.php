<?php
// accommodation.php - Accommodation Listing (Page to display available hotels and rooms)
require_once 'includes/db.php';
include_once 'includes/header.php';

// Fetch all accommodation records from the database
$query = "SELECT * FROM accommodation ORDER BY price_range ASC";
$result = $conn->query($query);
?>

<section class="container" style="margin-top: 3rem; margin-bottom: 5rem;">
    <div class="section-title">
        <h2>Stay in Comfort</h2>
        <p>We partner with the best hotels and villas to ensure your stays are relaxing and memorable.</p>
    </div>

    <div class="package-grid" style="margin-top: 3rem;">
        <?php
        $query = "SELECT * FROM accommodation";
        $result = $conn->query($query);
        if ($result && $result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo '
                <div class="package-card">
                    <img src="images/' . $row['image'] . '" alt="' . $row['name'] . '" style="width: 100%; height: 250px; object-fit: cover;">
                    <div class="package-content">
                        <h3>' . $row['name'] . '</h3>
                        <p style="color: #64748b; font-size: 0.9rem; margin-bottom: 1rem;">' . $row['facilities'] . '</p>
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <span class="badge" style="background: #f1f5f9; color: var(--primary-blue);">' . $row['type'] . '</span>
                            <span style="font-weight: 600; color: var(--secondary-teal);">' . $row['price_range'] . '</span>
                        </div>
                    </div>
                </div>';
            }
        } else {
            echo '<p>No accommodation options available at the moment.</p>';
        }
        ?>
    </div>
</section>

<?php include_once 'includes/footer.php'; ?>
