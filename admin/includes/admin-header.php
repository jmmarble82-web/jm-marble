<?php
if (!isset($adminPage)) $adminPage = 'dashboard';
$adminPageTitle = 'Dashboard';

switch ($adminPage) {
    case 'leads': $adminPageTitle = 'Lead Management'; break;
    case 'products': $adminPageTitle = 'Products'; break;
    case 'quotations': $adminPageTitle = 'Quotation Generator'; break;
    case 'projects': $adminPageTitle = 'Projects'; break;
    case 'dashboard': default: $adminPageTitle = 'Dashboard'; break;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title><?php echo $adminPageTitle; ?> - JM Marble Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="stylesheet" href="/assets/css/admin.css">
</head>
<body>
    <div class="admin-wrapper">
        <!-- Sidebar -->
        <aside class="admin-sidebar">
            <div class="sidebar-header">
                <h2>JM <span>Marble</span></h2>
                <p>Admin Panel</p>
            </div>
            <nav class="sidebar-menu">
                <a href="/admin/" class="sidebar-menu-item <?php echo $adminPage === 'dashboard' ? 'active' : ''; ?>">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>

                <div class="sidebar-menu-label">Management</div>

                <a href="/admin/leads.php" class="sidebar-menu-item <?php echo $adminPage === 'leads' ? 'active' : ''; ?>">
                    <i class="fas fa-users"></i> Leads / Enquiries
                </a>
                <a href="/admin/products.php" class="sidebar-menu-item <?php echo $adminPage === 'products' ? 'active' : ''; ?>">
                    <i class="fas fa-box"></i> Products
                </a>
                <a href="/admin/projects.php" class="sidebar-menu-item <?php echo $adminPage === 'projects' ? 'active' : ''; ?>">
                    <i class="fas fa-images"></i> Projects
                </a>

                <div class="sidebar-menu-label">Tools</div>

                <a href="/admin/quotations.php" class="sidebar-menu-item <?php echo $adminPage === 'quotations' ? 'active' : ''; ?>">
                    <i class="fas fa-file-invoice"></i> Quotation Generator
                </a>

                <div class="sidebar-divider"></div>

                <a href="/" class="sidebar-menu-item" target="_blank">
                    <i class="fas fa-external-link-alt"></i> View Website
                </a>
                <a href="/admin/logout.php" class="sidebar-menu-item">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="admin-main">
            <!-- Top Bar -->
            <div class="admin-topbar">
                <div style="display: flex; align-items: center; gap: 15px;">
                    <button class="sidebar-toggle"><i class="fas fa-bars"></i></button>
                    <h1><?php echo $adminPageTitle; ?></h1>
                </div>
                <div class="admin-topbar-right">
                    <div class="admin-user">
                        <div class="admin-avatar">JM</div>
                        <span style="font-size: 0.9rem;">Admin</span>
                    </div>
                </div>
            </div>

            <!-- Content Area -->
            <div class="admin-content">
