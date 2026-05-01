<?php
// includes/auth.php
require_once 'db.php';

class Auth {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }
    
    public function register($username, $email, $password, $full_name = '') {
        $conn = $this->db->getConnection();
        
        // Check if email exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) {
            return ['success' => false, 'message' => 'Email already registered'];
        }
        
        // Check if username exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) {
            return ['success' => false, 'message' => 'Username already taken'];
        }
        
        // Hash password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        // Insert user
        $stmt = $conn->prepare("INSERT INTO users (username, email, password, full_name) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $username, $email, $hashed_password, $full_name);
        
        if ($stmt->execute()) {
            $user_id = $this->db->lastInsertId();
            
            // Add default badge
            $stmt = $conn->prepare("INSERT INTO user_badges (user_id, badge_name) VALUES (?, 'New Member')");
            $stmt->bind_param("i", $user_id);
            $stmt->execute();
            
            $this->logActivity($user_id, 'register', 'User registered');
            
            return ['success' => true, 'message' => 'Registration successful'];
        }
        
        return ['success' => false, 'message' => 'Registration failed'];
    }
    
    public function login($email, $password, $remember = false) {
        $conn = $this->db->getConnection();
        
        $stmt = $conn->prepare("SELECT id, username, email, password, full_name, avatar, contributions FROM users WHERE email = ? AND is_active = 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            
            if (password_verify($password, $user['password'])) {
                // Update last login
                $stmt = $conn->prepare("UPDATE users SET last_login = NOW() WHERE id = ?");
                $stmt->bind_param("i", $user['id']);
                $stmt->execute();
                
                // Set session
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['full_name'] = $user['full_name'];
                $_SESSION['avatar'] = $user['avatar'];
                $_SESSION['logged_in'] = true;
                
                // Remember me
                if ($remember) {
                    $token = bin2hex(random_bytes(32));
                    setcookie('remember_token', $token, time() + (86400 * 30), "/");
                    
                    $stmt = $conn->prepare("UPDATE users SET remember_token = ? WHERE id = ?");
                    $stmt->bind_param("si", $token, $user['id']);
                    $stmt->execute();
                }
                
                $this->logActivity($user['id'], 'login', 'User logged in');
                
                return ['success' => true, 'message' => 'Login successful'];
            }
        }
        
        return ['success' => false, 'message' => 'Invalid email or password'];
    }
    
    public function isLoggedIn() {
        if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
            return true;
        }
        
        // Check remember me token
        if (isset($_COOKIE['remember_token'])) {
            $conn = $this->db->getConnection();
            $token = $_COOKIE['remember_token'];
            $stmt = $conn->prepare("SELECT id, username, email, full_name, avatar FROM users WHERE remember_token = ? AND is_active = 1");
            $stmt->bind_param("s", $token);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows === 1) {
                $user = $result->fetch_assoc();
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['full_name'] = $user['full_name'];
                $_SESSION['avatar'] = $user['avatar'];
                $_SESSION['logged_in'] = true;
                return true;
            }
        }
        
        return false;
    }
    
    public function getCurrentUser() {
        if (!$this->isLoggedIn()) {
            return null;
        }
        
        $conn = $this->db->getConnection();
        $stmt = $conn->prepare("SELECT id, username, email, full_name, avatar, contributions, join_date, last_login FROM users WHERE id = ?");
        $stmt->bind_param("i", $_SESSION['user_id']);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            $user['badges'] = $this->getUserBadges($user['id']);
            return $user;
        }
        
        return null;
    }
    
    public function getUserBadges($user_id) {
        $conn = $this->db->getConnection();
        $stmt = $conn->prepare("SELECT badge_name FROM user_badges WHERE user_id = ? ORDER BY awarded_date DESC");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $badges = [];
        while ($row = $result->fetch_assoc()) {
            $badges[] = $row['badge_name'];
        }
        
        return $badges;
    }
    
    public function logActivity($user_id, $activity_type, $description) {
        $conn = $this->db->getConnection();
        $stmt = $conn->prepare("INSERT INTO user_activities (user_id, activity_type, description) VALUES (?, ?, ?)");
        $stmt->bind_param("iss", $user_id, $activity_type, $description);
        $stmt->execute();
    }
    
    public function getUserActivities($user_id, $limit = 10) {
        $conn = $this->db->getConnection();
        $stmt = $conn->prepare("SELECT activity_type, description, created_at FROM user_activities WHERE user_id = ? ORDER BY created_at DESC LIMIT ?");
        $stmt->bind_param("ii", $user_id, $limit);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $activities = [];
        while ($row = $result->fetch_assoc()) {
            $activities[] = $row;
        }
        
        return $activities;
    }
    
    public function logout() {
        if ($this->isLoggedIn()) {
            $this->logActivity($_SESSION['user_id'], 'logout', 'User logged out');
            
            // Clear remember token
            $conn = $this->db->getConnection();
            $stmt = $conn->prepare("UPDATE users SET remember_token = NULL WHERE id = ?");
            $stmt->bind_param("i", $_SESSION['user_id']);
            $stmt->execute();
            setcookie('remember_token', '', time() - 3600, "/");
        }
        
        $_SESSION = array();
        session_destroy();
        return true;
    }
    
    public function updateContributions($user_id, $increment = 1) {
        $conn = $this->db->getConnection();
        $stmt = $conn->prepare("UPDATE users SET contributions = contributions + ? WHERE id = ?");
        $stmt->bind_param("ii", $increment, $user_id);
        $stmt->execute();
        
        // Check for badge milestones
        $stmt = $conn->prepare("SELECT contributions FROM users WHERE id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $contributions = $result->fetch_assoc()['contributions'];
        
        $badges = [
            5 => 'Contributor',
            10 => 'Active Member',
            25 => 'Wildlife Champion',
            50 => 'Conservation Hero'
        ];
        
        foreach ($badges as $threshold => $badge) {
            if ($contributions >= $threshold) {
                $stmt = $conn->prepare("INSERT IGNORE INTO user_badges (user_id, badge_name) VALUES (?, ?)");
                $stmt->bind_param("is", $user_id, $badge);
                $stmt->execute();
            }
        }
    }
}

$auth = new Auth();
?>