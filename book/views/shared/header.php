<?php
// Shared header component for dashboards
if (!isset($pageTitle)) {
    $pageTitle = 'Dashboard';
}
if (!isset($userRole)) {
    $userRole = $_SESSION['role'] ?? 'user';
}
if (!isset($userName)) {
    $userName = $_SESSION['name'] ?? 'User';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="assets/css/shared.css">
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
    
    <!-- jQuery and DataTables JS -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <?php if (isset($additionalCSS) && is_array($additionalCSS)): ?>
        <?php foreach ($additionalCSS as $css): ?>
            <link rel="stylesheet" href="<?php echo $css; ?>">
        <?php endforeach; ?>
    <?php endif; ?>
    <?php if (isset($additionalJS) && is_array($additionalJS)): ?>
        <?php foreach ($additionalJS as $js): ?>
            <script src="<?php echo $js; ?>"></script>
        <?php endforeach; ?>
    <?php endif; ?>
</head>
<body class="dashboard-container">
    <header class="modern-header">
        <div class="header-content">
            <div class="header-left">
                <div class="brand-section">
                    <div class="brand-icon">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M19 3H5C3.9 3 3 3.9 3 5V19C3 20.1 3.9 21 5 21H19C20.1 21 21 20.1 21 19V5C21 3.9 20.1 3 19 3ZM19 19H5V8H19V19ZM7 10V12H9V10H7ZM11 10V12H13V10H11ZM15 10V12H17V10H15Z" fill="currentColor"/>
                        </svg>
                    </div>
                    <div class="brand-text">
                        <h1 class="brand-title"><?php echo htmlspecialchars($pageTitle); ?></h1>
                        <p class="brand-subtitle">Management System</p>
                    </div>
                </div>
            </div>
            <div class="header-right">
                <div class="header-actions">
                    <div class="header-status">
                        <div id="last-update" class="last-update-text"></div>
                        <div class="connection-status online" title="Connected">
                            <div class="status-dot"></div>
                        </div>
                    </div>
                    <div class="user-profile">
                        <div class="user-avatar">
                            <span class="avatar-text"><?php echo strtoupper(substr($userName, 0, 2)); ?></span>
                        </div>
                        <div class="user-info">
                            <span class="user-name"><?php echo htmlspecialchars($userName); ?></span>
                            <span class="user-role role-<?php echo $userRole; ?>"><?php echo ucfirst($userRole); ?></span>
                        </div>
                    </div>
                    <a href="logout.php" class="logout-btn" title="Logout">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M17 7L15.59 8.41L18.17 11H8V13H18.17L15.59 15.59L17 17L22 12L17 7ZM4 5H12V3H4C2.9 3 2 3.9 2 5V19C2 20.1 2.9 21 4 21H12V19H4V5Z" fill="currentColor"/>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </header>
    <main class="dashboard-content">