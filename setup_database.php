<?php
// setup_database.php - Run this file once to create the database and tables

$host = 'localhost';
$user = 'root';
$password = '';

// Create connection without database
$conn = new mysqli($host, $user, $password);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create database
$sql = "CREATE DATABASE IF NOT EXISTS urban_wildlife_db";
if ($conn->query($sql) === TRUE) {
    echo "Database created successfully<br>";
} else {
    echo "Error creating database: " . $conn->error . "<br>";
}

// Select database
$conn->select_db("urban_wildlife_db");

// Users table
$users_table = "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100),
    avatar VARCHAR(10) DEFAULT '👤',
    contributions INT DEFAULT 0,
    join_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_login TIMESTAMP NULL,
    is_active BOOLEAN DEFAULT TRUE,
    reset_token VARCHAR(255) NULL,
    reset_token_expiry DATETIME NULL,
    INDEX idx_email (email),
    INDEX idx_username (username)
)";

if ($conn->query($users_table) === TRUE) {
    echo "Users table created successfully<br>";
} else {
    echo "Error creating users table: " . $conn->error . "<br>";
}

// User badges table
$badges_table = "CREATE TABLE IF NOT EXISTS user_badges (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    badge_name VARCHAR(100) NOT NULL,
    awarded_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user (user_id)
)";

if ($conn->query($badges_table) === TRUE) {
    echo "User badges table created successfully<br>";
} else {
    echo "Error creating badges table: " . $conn->error . "<br>";
}

// Wildlife sightings table
$sightings_table = "CREATE TABLE IF NOT EXISTS wildlife_sightings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    species VARCHAR(100) NOT NULL,
    location VARCHAR(255) NOT NULL,
    latitude DECIMAL(10,8),
    longitude DECIMAL(11,8),
    description TEXT,
    image_url VARCHAR(500),
    sighting_date DATETIME NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user (user_id),
    INDEX idx_status (status)
)";

if ($conn->query($sightings_table) === TRUE) {
    echo "Wildlife sightings table created successfully<br>";
} else {
    echo "Error creating sightings table: " . $conn->error . "<br>";
}

// User activities table
$activities_table = "CREATE TABLE IF NOT EXISTS user_activities (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    activity_type VARCHAR(50) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user (user_id),
    INDEX idx_created (created_at)
)";

if ($conn->query($activities_table) === TRUE) {
    echo "User activities table created successfully<br>";
} else {
    echo "Error creating activities table: " . $conn->error . "<br>";
}

// Insert demo user (password: demo123)
$demo_password = password_hash('demo123', PASSWORD_DEFAULT);
$check_user = $conn->query("SELECT id FROM users WHERE email = 'demo@urbanwildlife.org'");

if ($check_user->num_rows == 0) {
    $insert_demo = "INSERT INTO users (username, email, password, full_name, contributions) VALUES 
                    ('demo_user', 'demo@urbanwildlife.org', '$demo_password', 'Demo User', 12)";
    if ($conn->query($insert_demo) === TRUE) {
        $user_id = $conn->insert_id;
        
        // Add badges for demo user
        $conn->query("INSERT INTO user_badges (user_id, badge_name) VALUES ($user_id, 'New Member')");
        $conn->query("INSERT INTO user_badges (user_id, badge_name) VALUES ($user_id, 'Nature Lover')");
        $conn->query("INSERT INTO user_badges (user_id, badge_name) VALUES ($user_id, 'First Report')");
        
        echo "Demo user created successfully (email: demo@urbanwildlife.org, password: demo123)<br>";
    }
}

$conn->close();
echo "<br>Setup completed! <a href='index.php'>Go to Homepage</a>";
?>