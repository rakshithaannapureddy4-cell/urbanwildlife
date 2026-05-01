<?php
// about.php
require_once 'includes/config.php';
require_once 'includes/auth.php';

$page_title = 'About Us';
include 'includes/header.php';
?>

<section class="page-header">
    <div class="container">
        <h1>About Urban Wildlife Project</h1>
        <p>Learn about our mission and impact</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="about-content">
            <h2>Our Mission</h2>
            <p>To create sustainable urban environments where wildlife and communities can thrive together through education, conservation, and community action.</p>
            
            <h2>Our Vision</h2>
            <p>A world where cities are designed to support biodiversity and where every citizen is empowered to protect local wildlife.</p>
            
            <h2>What We Do</h2>
            <div class="about-grid">
                <div class="about-card">
                    <i class="fas fa-chart-line"></i>
                    <h3>Research</h3>
                    <p>Conduct scientific research on urban wildlife populations and behavior patterns.</p>
                </div>
                <div class="about-card">
                    <i class="fas fa-hand-holding-heart"></i>
                    <h3>Education</h3>
                    <p>Provide educational programs and resources to schools and communities.</p>
                </div>
                <div class="about-card">
                    <i class="fas fa-leaf"></i>
                    <h3>Conservation</h3>
                    <p>Implement conservation projects to protect and restore urban habitats.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.page-header {
    background: linear-gradient(135deg, #2c5f2d, #1a3a1a);
    color: white;
    padding: 4rem 0;
    text-align: center;
}

.about-content {
    max-width: 800px;
    margin: 0 auto;
}

.about-content h2 {
    color: #2c5f2d;
    margin: 2rem 0 1rem;
}

.about-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 2rem;
    margin-top: 2rem;
}

.about-card {
    text-align: center;
    padding: 2rem;
    background: #f9f9f9;
    border-radius: 10px;
}

.about-card i {
    font-size: 2.5rem;
    color: #2c5f2d;
    margin-bottom: 1rem;
}
</style>

<?php include 'includes/footer.php'; ?>