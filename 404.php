<?php
$pageTitle = '404 - Page Not Found | JM Marble';
$currentPage = '';
require_once __DIR__ . '/includes/header.php';
?>

<section class="page-header" style="padding: 100px 0;">
    <div class="container" style="text-align: center;">
        <h1 style="font-size: 5rem; color: var(--gold); margin-bottom: 10px;">404</h1>
        <h2 style="color: var(--white); margin-bottom: 15px;">Page Not Found</h2>
        <p>The page you are looking for does not exist or has been moved.</p>
        <div style="margin-top: 30px; display: flex; gap: 15px; justify-content: center; flex-wrap: wrap;">
            <a href="/" class="btn btn-gold"><i class="fas fa-home"></i> Go to Homepage</a>
            <a href="/products" class="btn btn-primary"><i class="fas fa-th-large"></i> View Products</a>
            <a href="/contact" class="btn btn-outline" style="border-color: var(--white); color: var(--white);"><i class="fas fa-phone"></i> Contact Us</a>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
