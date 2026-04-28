<?php
// transport.php - Transport Services
require_once 'includes/db.php';
include_once 'includes/header.php';
?>

<section class="container" style="margin-top: 3rem; margin-bottom: 50px;">
    <div class="section-title">
        <h2>Safe & Reliable Transportation</h2>
        <p>Travel in style across Sri Lanka with our fleet of modern, air-conditioned vehicles.</p>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem; margin-top: 3rem;">
        <?php
        $query = "SELECT * FROM transport";
        $result = $conn->query($query);
        if ($result && $result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                $icon = 'fa-car';
                if (stripos($row['type'], 'van') !== false) $icon = 'fa-shuttle-van';
                if (stripos($row['type'], 'bus') !== false || stripos($row['type'], 'coach') !== false) $icon = 'fa-bus';

                echo '
                <div class="table-container" style="text-align: center;">
                    <i class="fas ' . $icon . ' fa-3x" style="color: var(--secondary-teal); margin-bottom: 1rem;"></i>
                    <h3>' . $row['vehicle_name'] . '</h3>
                    <p style="color: #64748b; margin-bottom: 1.5rem;">' . $row['description'] . ' (Capacity: ' . $row['capacity'] . ')</p>
                    <span class="price">$' . number_format($row['price_per_day'], 2) . ' / day</span>
                </div>';
            }
        } else {
            echo '<p style="grid-column: 1/-1; text-align: center;">No transportation options available at the moment.</p>';
        }
        ?>
    </div>

    <div style="margin-top: 4rem; background: var(--primary-blue); color: white; padding: 3rem; border-radius: 10px; text-align: center;">
        <h2>Need an Airport Transfer?</h2>
        <p style="margin: 1rem 0 2rem;">We provide 24/7 pickup and drop-off services from Colombo International Airport (BIA).</p>
        <a href="inquiry.php" class="btn-search" style="text-decoration: none; display: inline-block;">Request a Pickup</a>
    </div>
</section>

<?php include_once 'includes/footer.php'; ?>
