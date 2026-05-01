<?php
// index.php
require_once 'includes/config.php';
require_once 'includes/auth.php';

$page_title = 'Home';
$extra_css = 'css/home.css';
include 'includes/header.php';
?>

<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <h1>Protecting Urban Wildlife Together</h1>
        <p>Join us in creating sustainable cities where humans and wildlife thrive together</p>
        <a href="register.php" class="btn btn-primary">Get Started</a>
        <a href="about.php" class="btn btn-outline">Learn More</a>
        
        <div class="hero-stats">
            <div class="stat-item">
                <span class="stat-number">500+</span>
                <span class="stat-label">Wildlife Sightings</span>
            </div>
            <div class="stat-item">
                <span class="stat-number">200+</span>
                <span class="stat-label">Active Members</span>
            </div>
            <div class="stat-item">
                <span class="stat-number">50+</span>
                <span class="stat-label">Species Protected</span>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="section">
    <div class="container">
        <div class="section-title">
            <h2>How We Make a Difference</h2>
            <p>Our comprehensive approach to urban wildlife conservation</p>
        </div>
        
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">🔍</div>
                <h3>Monitor & Track</h3>
                <p>Track wildlife populations and movement patterns in urban areas</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">🌿</div>
                <h3>Habitat Conservation</h3>
                <p>Create and preserve green corridors for safe wildlife passage</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">📢</div>
                <h3>Awareness Campaigns</h3>
                <p>Educate communities about coexisting with urban wildlife</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">🤝</div>
                <h3>Community Action</h3>
                <p>Engage citizens in conservation efforts and citizen science</p>
            </div>
        </div>
    </div>
</section>

<!-- Impact Metrics -->
<section class="section" style="background: #f5f5f5;">
    <div class="container">
        <div class="section-title">
            <h2>Our Impact So Far</h2>
            <p>Making a real difference in urban ecosystems</p>
        </div>
        
        <div class="metrics-grid">
            <div class="metric">
                <i class="fas fa-tree"></i>
                <h3>1,200+</h3>
                <p>Trees Planted</p>
            </div>
            <div class="metric">
                <i class="fas fa-paw"></i>
                <h3>850+</h3>
                <p>Animals Rescued</p>
            </div>
            <div class="metric">
                <i class="fas fa-users"></i>
                <h3>5,000+</h3>
                <p>Volunteers</p>
            </div>
            <div class="metric">
                <i class="fas fa-globe"></i>
                <h3>25+</h3>
                <p>Cities Impacted</p>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="section">
    <div class="container">
        <div class="cta-section">
            <h2>Ready to Make a Difference?</h2>
            <p>Join thousands of wildlife enthusiasts in protecting urban biodiversity</p>
            <div class="cta-buttons">
                <a href="register.php" class="btn btn-primary">Join Now</a>
                <a href="contact.php" class="btn btn-outline">Contact Us</a>
            </div>
        </div>
    </div>
</section>

<style>
.hero {
    background: linear-gradient(135deg, #2c5f2d, #1a3a1a);
    color: white;
    padding: 4rem 0;
    text-align: center;
}

.hero h1 {
    font-size: 3rem;
    margin-bottom: 1rem;
}

.hero p {
    font-size: 1.2rem;
    margin-bottom: 2rem;
}

.hero-stats {
    display: flex;
    justify-content: center;
    gap: 3rem;
    margin-top: 3rem;
    flex-wrap: wrap;
}

.stat-item {
    text-align: center;
}

.stat-number {
    font-size: 2rem;
    font-weight: bold;
    display: block;
}

.features-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 2rem;
}

.feature-card {
    text-align: center;
    padding: 2rem;
    background: white;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    transition: transform 0.3s;
}

.feature-card:hover {
    transform: translateY(-5px);
}

.feature-icon {
    font-size: 3rem;
    margin-bottom: 1rem;
}

.metrics-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 2rem;
    text-align: center;
}

.metric i {
    font-size: 2.5rem;
    color: #2c5f2d;
    margin-bottom: 1rem;
}

.metric h3 {
    font-size: 2rem;
    color: #2c5f2d;
}

.cta-section {
    background: linear-gradient(135deg, #2c5f2d, #1a3a1a);
    color: white;
    text-align: center;
    padding: 4rem 2rem;
    border-radius: 10px;
}

.cta-buttons {
    display: flex;
    gap: 1rem;
    justify-content: center;
    margin-top: 2rem;
}

.btn {
    display: inline-block;
    padding: 12px 24px;
    border-radius: 5px;
    text-decoration: none;
    font-weight: bold;
}

.btn-primary {
    background: #ff9800;
    color: white;
}

.btn-outline {
    background: transparent;
    border: 2px solid white;
    color: white;
}

@media (max-width: 768px) {
    .hero h1 {
        font-size: 2rem;
    }
    
    .hero-stats {
        flex-direction: column;
        gap: 1rem;
    }
    
    .features-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<?php include 'includes/footer.php'; ?>