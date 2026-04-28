<?php
// contact.php - Contact Us
require_once 'includes/db.php';
include_once 'includes/header.php';
?>

<section class="container" style="margin-top: 3rem; margin-bottom: 5rem;">
    <div class="section-title">
        <h2>Contact GlobeTrek Adventures</h2>
        <p>We are here to help you plan your perfect Sri Lankan getaway.</p>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 4rem; margin-top: 3rem;">
        <div>
            <div class="table-container" style="padding: 2.5rem;">
                <h3 style="margin-bottom: 1.5rem;">Agency Details</h3>
                <ul style="font-size: 1.1rem; line-height: 2;">
                    <li><i class="fas fa-map-marker-alt" style="color: var(--secondary-teal); width: 30px;"></i> 123 Beach Road, Negombo, Sri Lanka</li>
                    <li><i class="fas fa-phone" style="color: var(--secondary-teal); width: 30px;"></i> +94 31 123 4567</li>
                    <li><i class="fas fa-envelope" style="color: var(--secondary-teal); width: 30px;"></i> info@globetrek.com</li>
                    <li><i class="fas fa-clock" style="color: var(--secondary-teal); width: 30px;"></i> Mon - Sat: 9:00 AM - 6:00 PM</li>
                </ul>

                <hr style="margin: 2rem 0; opacity: 0.1;">

                <h3 style="margin-bottom: 1rem;">Social Media</h3>
                <div class="social-links">
                    <a href="#" style="background: rgba(15, 76, 129, 0.1); color: var(--primary-blue); width: 45px; height: 45px;"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" style="background: rgba(15, 76, 129, 0.1); color: var(--primary-blue); width: 45px; height: 45px;"><i class="fab fa-instagram"></i></a>
                    <a href="#" style="background: rgba(15, 76, 129, 0.1); color: var(--primary-blue); width: 45px; height: 45px;"><i class="fab fa-twitter"></i></a>
                </div>
            </div>
        </div>

        <div>
            <div class="table-container" style="padding: 2.5rem; text-align: center;">
                <i class="fas fa-comment-dots fa-4x" style="color: var(--accent-orange); margin-bottom: 1.5rem;"></i>
                <h3>Need a Quick Response?</h3>
                <p style="margin: 1rem 0 2rem; color: #64748b;">
                    Use our interactive inquiry system to send us a message. Our staff will get back to you within 24 hours.
                </p>
                <a href="inquiry.php" class="btn-block" style="text-align: center; display: inline-block; padding: 1rem 3rem;">Submit Inquiry Now</a>
            </div>
        </div>
    </div>
</section>

<!-- Google Maps Placeholder -->
<section style="height: 400px; background: #e2e8f0; display: flex; align-items: center; justify-content: center; color: #64748b;">
    <div class="text-center">
        <i class="fas fa-map-marked-alt fa-3x"></i>
        <p style="margin-top: 1rem;">Interactive Map Placeholder (Integrate Google Maps API here)</p>
    </div>
</section>

<?php include_once 'includes/footer.php'; ?>
