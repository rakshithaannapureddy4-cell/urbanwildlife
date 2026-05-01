<?php
// logout.php
require_once 'includes/config.php';
require_once 'includes/auth.php';

$auth->logout();
header('Location: index.php?message=logged_out');
exit();
?>