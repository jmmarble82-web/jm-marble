<?php
if (!isset($pageTitle)) $pageTitle = 'JM Marble';
if (!isset($pageDescription)) $pageDescription = 'Premium Granite, Marble & Chokhat supplier in Delhi NCR. Best quality granite chokhat, Jodhpuriya chokhat, marble flooring and granite stone at competitive prices.';
if (!isset($pageKeywords)) $pageKeywords = 'granite chokhat delhi, marble supplier delhi, jodhpuriya chokhat, granite stone supplier, marble flooring';
if (!isset($currentPage)) $currentPage = '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo htmlspecialchars($pageDescription); ?>">
    <meta name="keywords" content="<?php echo htmlspecialchars($pageKeywords); ?>">
    <meta name="author" content="JM Marble">
    <meta name="robots" content="index, follow">

    <!-- Open Graph -->
    <meta property="og:title" content="<?php echo htmlspecialchars($pageTitle); ?>">
    <meta property="og:description" content="<?php echo htmlspecialchars($pageDescription); ?>">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="en_IN">

    <title><?php echo htmlspecialchars($pageTitle); ?></title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Main CSS -->
    <link rel="stylesheet" href="/assets/css/style.css">

    <!-- Google Analytics Placeholder -->
    <!-- Replace GA_MEASUREMENT_ID with your actual Google Analytics ID -->
    <!--
    <script async src="https://www.googletagmanager.com/gtag/js?id=GA_MEASUREMENT_ID"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', 'GA_MEASUREMENT_ID');
    </script>
    -->
</head>
<body>

<!-- Header -->
<header class="header">
    <div class="header-top">
        <div class="container">
            <div class="header-top-left">
                <span><i class="fas fa-phone-alt"></i> <a href="tel:+919034795377">+91 90347 95377</a></span>
                <span><i class="fas fa-map-marker-alt"></i> Delhi NCR, India</span>
            </div>
            <div class="header-top-right">
                <a href="https://wa.me/919034795377" target="_blank"><i class="fab fa-whatsapp"></i> WhatsApp Us</a>
            </div>
        </div>
    </div>

    <div class="header-main">
        <div class="container">
            <a href="/" class="logo">
                <div>
                    <h1>JM <span>Marble</span></h1>
                    <p>Premium Stone Solutions</p>
                </div>
            </a>

            <nav class="nav-menu" id="navMenu">
                <a href="/" class="<?php echo $currentPage === 'home' ? 'active' : ''; ?>">Home</a>
                <a href="/products" class="<?php echo $currentPage === 'products' ? 'active' : ''; ?>">Products</a>
                <a href="/gallery" class="<?php echo $currentPage === 'gallery' ? 'active' : ''; ?>">Gallery</a>
                <a href="/enquiry" class="<?php echo $currentPage === 'enquiry' ? 'active' : ''; ?>">Enquiry</a>
                <a href="/about" class="<?php echo $currentPage === 'about' ? 'active' : ''; ?>">About Us</a>
                <a href="/contact" class="<?php echo $currentPage === 'contact' ? 'active' : ''; ?>">Contact</a>
                <a href="/enquiry" class="nav-cta"><i class="fas fa-file-alt"></i> Get Quote</a>
            </nav>

            <button class="menu-toggle" id="menuToggle" aria-label="Toggle navigation menu">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
    </div>
</header>
