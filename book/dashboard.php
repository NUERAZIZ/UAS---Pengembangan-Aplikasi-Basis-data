<?php
require_once 'auth.php';

$auth = new Auth();
$auth->requireLogin();

$role = $auth->getUserRole();

// Redirect based on role
if ($role === 'admin') {
    header('Location: admin_dashboard.php');
} else {
    header('Location: branch_dashboard.php');
}
exit();
?>