<?php
// guides.php - Travel Guides (Page to display information about professional tour guides)
require_once 'includes/db.php';
include_once 'includes/header.php';

// Fetch all guides from the database
$query = "SELECT * FROM guides ORDER BY name ASC";
$result = $conn->query($query);
?>

<section class="container" style="margin-top: 3rem; margin-bottom: 5rem;">
    <div class="section-title">
        <h2>Our Professional Guides</h2>
        <p>Our guides are licensed experts who are passionate about sharing the history and culture of Sri Lanka.</p>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 2rem; margin-top: 3rem;">
        <?php
        if ($result && $result->num_rows > 0) {
            // Loop through each guide record
            while($row = $result->fetch_assoc()) {
                echo '
                <div class="package-card" style="text-align: center; padding: 2rem;">
                    <div style="width: 120px; height: 120px; margin: 0 auto 1.5rem; overflow: hidden; border-radius: 50%; border: 3px solid var(--secondary-teal);">
                        <img src="images/guide-placeholder.png" alt="Guide" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    <h3>' . $row['name'] . '</h3>
                    <p style="color: var(--secondary-teal); font-weight: 600; font-size: 0.9rem; margin-bottom: 1rem;">' . $row['specialization'] . '</p>
                    <div style="font-size: 0.8rem; color: #64748b; margin-bottom: 1rem;">
                        <span><i class="fas fa-award"></i> ' . $row['experience'] . ' Experience</span><br>
                        <span><i class="fas fa-language"></i> ' . $row['languages'] . '</span>
                    </div>
                    <p style="color: #64748b; font-size: 0.85rem; line-height: 1.6;">' . $row['description'] . '</p>
                    <a href="contact.php" class="btn-view" style="display:inline-block; margin-top: 1.5rem; background: var(--secondary-teal); border:none; color:white; padding: 0.5rem 1.5rem; border-radius: 5px; text-decoration:none;">Contact Guide</a>
                </div>';
            }
        } else {
            echo '<p style="text-align:center; grid-column: 1/-1;">No guides available at the moment.</p>';
        }
        ?>
    </div>
</section>

<?php include_once 'includes/footer.php'; ?>
