<?php
// dashboard.php
require_once 'includes/config.php';
require_once 'includes/auth.php';

if (!$auth->isLoggedIn()) {
    header('Location: login.php');
    exit();
}

$page_title = 'Dashboard';
$user = $auth->getCurrentUser();
$activities = $auth->getUserActivities($user['id'], 10);

include 'includes/header.php';
?>

<div class="dashboard-container">
    <div class="dashboard-header">
        <div class="container">
            <h1>Welcome back, <?php echo htmlspecialchars($user['full_name'] ?: $user['username']); ?>! <?php echo $user['avatar']; ?></h1>
            <p>Track your wildlife conservation journey</p>
        </div>
    </div>
    
    <div class="container">
        <div class="stats-grid">
            <div class="stat-card">
                <i class="fas fa-calendar-alt"></i>
                <div class="stat-value"><?php echo date('M j, Y', strtotime($user['join_date'])); ?></div>
                <div class="stat-label">Member Since</div>
            </div>
            
            <div class="stat-card">
                <i class="fas fa-leaf"></i>
                <div class="stat-value"><?php echo $user['contributions']; ?></div>
                <div class="stat-label">Contributions</div>
            </div>
            
            <div class="stat-card">
                <i class="fas fa-trophy"></i>
                <div class="stat-value"><?php echo count($user['badges']); ?></div>
                <div class="stat-label">Badges</div>
            </div>
        </div>
        
        <div class="dashboard-grid">
            <div class="dashboard-card">
                <h3><i class="fas fa-award"></i> Your Badges</h3>
                <?php if (empty($user['badges'])): ?>
                    <p>No badges yet. Start contributing!</p>
                <?php else: ?>
                    <?php foreach ($user['badges'] as $badge): ?>
                        <div class="badge-item">
                            <i class="fas fa-medal"></i>
                            <span><?php echo htmlspecialchars($badge); ?></span>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
            
            <div class="dashboard-card">
                <h3><i class="fas fa-bolt"></i> Quick Actions</h3>
                <div class="quick-actions">
                    <a href="report-sighting.php" class="action-btn">Report Sighting</a>
                    <a href="gallery.php" class="action-btn">View Gallery</a>
                    <a href="stats.php" class="action-btn">View Stats</a>
                </div>
            </div>
        </div>
        
        <div class="dashboard-card">
            <h3><i class="fas fa-history"></i> Recent Activity</h3>
            <?php if (empty($activities)): ?>
                <p>No recent activities.</p>
            <?php else: ?>
                <ul class="activity-list">
                    <?php foreach ($activities as $activity): ?>
                        <li>
                            <i class="fas fa-<?php echo $activity['activity_type'] === 'login' ? 'sign-in-alt' : 'user-plus'; ?>"></i>
                            <div>
                                <strong><?php echo ucfirst($activity['activity_type']); ?></strong>
                                <p><?php echo htmlspecialchars($activity['description']); ?></p>
                                <small><?php echo date('F j, Y g:i A', strtotime($activity['created_at'])); ?></small>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
.dashboard-container {
    min-height: calc(100vh - 200px);
    background: #f9f9f9;
}

.dashboard-header {
    background: linear-gradient(135deg, #2c5f2d, #1a3a1a);
    color: white;
    padding: 2rem 0;
    margin-bottom: 2rem;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 1.5rem;
    margin-bottom: 2rem;
}

.stat-card {
    background: white;
    padding: 1.5rem;
    border-radius: 12px;
    text-align: center;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
}

.stat-card i {
    font-size: 2rem;
    color: #2c5f2d;
    margin-bottom: 1rem;
}

.stat-value {
    font-size: 2rem;
    font-weight: bold;
    color: #333;
}

.dashboard-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 1.5rem;
    margin-bottom: 2rem;
}

.dashboard-card {
    background: white;
    padding: 1.5rem;
    border-radius: 12px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
}

.dashboard-card h3 {
    margin-bottom: 1rem;
    color: #2c5f2d;
}

.badge-item {
    background: #f0f7f0;
    padding: 10px;
    margin: 8px 0;
    border-radius: 8px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.badge-item i {
    color: #ffd700;
}

.quick-actions {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.action-btn {
    display: block;
    padding: 12px;
    background: #f0f0f0;
    text-align: center;
    border-radius: 8px;
    text-decoration: none;
    color: #333;
    transition: all 0.3s;
}

.action-btn:hover {
    background: #2c5f2d;
    color: white;
}

.activity-list {
    list-style: none;
    padding: 0;
}

.activity-list li {
    padding: 1rem 0;
    border-bottom: 1px solid #eee;
    display: flex;
    gap: 1rem;
}

.activity-list li i {
    font-size: 1.2rem;
    color: #2c5f2d;
}

.activity-list small {
    color: #999;
    font-size: 0.8rem;
}
</style>

<?php include 'includes/footer.php'; ?>