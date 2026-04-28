<?php
// about.php - About Us
require_once 'includes/db.php';
include_once 'includes/header.php';
?>

<section class="container" style="margin-top: 3rem; margin-bottom: 5rem;">
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 4rem; align-items: center;">
        <div>
            <img src="images/hero-bg.png" alt="Travel" style="width: 100%; border-radius: 10px; box-shadow: var(--shadow);">
        </div>
        <div>
            <h2 style="font-size: 2.5rem; margin-bottom: 1.5rem;">Our Story</h2>
            <p style="font-size: 1.1rem; color: #4b5563; margin-bottom: 1.5rem;">
                GlobeTrek Adventures was founded with a simple mission: to reveal the hidden gems of Sri Lanka to the world. Based in the beautiful coastal city of Negombo, we have grown from a small local guide service into a premier travel and tourism company.
            </p>
            <p style="font-size: 1.1rem; color: #4b5563; margin-bottom: 1.5rem;">
                Whether you're looking for an adrenaline-pumping adventure in the highlands, a peaceful retreat on pristine beaches, or a deep dive into our rich 2,500-year history, our team of experts is here to make it happen.
            </p>
            <div style="display: flex; gap: 2rem; margin-top: 2rem;">
                <div>
                    <h3 style="color: var(--secondary-teal);">10+</h3>
                    <p style="font-size: 0.9rem;">Years Experience</p>
                </div>
                <div>
                    <h3 style="color: var(--secondary-teal);">5000+</h3>
                    <p style="font-size: 0.9rem;">Happy Travelers</p>
                </div>
                <div>
                    <h3 style="color: var(--secondary-teal);">50+</h3>
                    <p style="font-size: 0.9rem;">Tour Packages</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section style="background: white; padding: 5rem 0;">
    <div class="container text-center" style="text-align: center;">
        <h2 style="margin-bottom: 3rem;">Our Core Values</h2>
        <div class="package-grid">
            <div class="stat-card" style="padding: 2.5rem;">
                <i class="fas fa-heart fa-3x" style="color: #ef4444; margin-bottom: 1.5rem;"></i>
                <h4>Passion</h4>
                <p>We love what we do and we share that love for travel with every guest.</p>
            </div>
            <div class="stat-card" style="padding: 2.5rem;">
                <i class="fas fa-leaf fa-3x" style="color: #22c55e; margin-bottom: 1.5rem;"></i>
                <h4>Sustainability</h4>
                <p>We promote eco-friendly tourism to preserve our beautiful island for future generations.</p>
            </div>
            <div class="stat-card" style="padding: 2.5rem;">
                <i class="fas fa-gem fa-3x" style="color: var(--accent-orange); margin-bottom: 1.5rem;"></i>
                <h4>Excellence</h4>
                <p>We strive for the highest quality in every detail of your journey.</p>
            </div>
        </div>
    </div>
</section>

<?php include_once 'includes/footer.php'; ?>
