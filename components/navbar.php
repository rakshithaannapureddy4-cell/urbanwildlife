<?php
require_once 'includes/auth.php';
$current_user = $auth->isLoggedIn() ? $auth->getCurrentUser() : null;
?>

<nav class="navbar">
    <div class="nav-container">
        <div class="logo">
            <a href="index.php">🦊 Urban Wildlife Project</a>
        </div>
        
        <ul class="nav-menu">
            <li><a href="index.php">Home</a></li>
            <li><a href="about.php">About</a></li>
            <li><a href="impacts.php">Impacts</a></li>
            <li><a href="stats.php">Statistics</a></li>
            <li><a href="case-studies.php">Case Studies</a></li>
            <li><a href="solutions.php">Solutions</a></li>
            <li><a href="gallery.php">Gallery</a></li>
            <li><a href="contact.php">Contact</a></li>
            
            <?php if ($current_user): ?>
                <li class="dropdown">
                    <a href="dashboard.php" class="user-menu">
                        <?php echo $current_user['avatar']; ?> 
                        <?php echo htmlspecialchars($current_user['username']); ?>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a href="dashboard.php">Dashboard</a></li>
                        <li><a href="profile.php">Profile</a></li>
                        <li><a href="my-sightings.php">My Sightings</a></li>
                        <li><hr></li>
                        <li><a href="logout.php">Logout</a></li>
                    </ul>
                </li>
            <?php else: ?>
                <li><a href="login.php" class="btn-login">Login</a></li>
                <li><a href="register.php" class="btn-register">Register</a></li>
            <?php endif; ?>
        </ul>
    </div>
</nav>

<style>
.navbar {
    background: #2c5f2d;
    color: white;
    padding: 1rem 0;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.nav-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.logo a {
    color: white;
    font-size: 1.5rem;
    font-weight: bold;
    text-decoration: none;
}

.nav-menu {
    display: flex;
    list-style: none;
    gap: 1.5rem;
    margin: 0;
    padding: 0;
    align-items: center;
}

.nav-menu a {
    color: white;
    text-decoration: none;
    transition: opacity 0.3s;
}

.nav-menu a:hover {
    opacity: 0.8;
}

.btn-login, .btn-register {
    padding: 0.5rem 1rem;
    border-radius: 5px;
}

.btn-login {
    background: transparent;
    border: 1px solid white;
}

.btn-register {
    background: #ff9800;
}

.dropdown {
    position: relative;
}

.dropdown-menu {
    display: none;
    position: absolute;
    top: 100%;
    right: 0;
    background: white;
    color: #333;
    min-width: 180px;
    border-radius: 5px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    list-style: none;
    padding: 0.5rem 0;
    z-index: 1000;
}

.dropdown:hover .dropdown-menu {
    display: block;
}

.dropdown-menu a {
    color: #333;
    padding: 0.5rem 1rem;
    display: block;
}

.dropdown-menu a:hover {
    background: #f0f0f0;
}

.dropdown-menu hr {
    margin: 0.5rem 0;
    border: none;
    border-top: 1px solid #eee;
}
</style>