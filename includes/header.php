<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- SEO Meta Tags -->
    <meta name="description" content="IFA Sanbato - Software Engineering Student and Full Stack Developer. View projects, blog posts, and get in touch for collaborations.">
    <meta name="keywords" content="IFA Sanbato, Software Engineer, Full Stack Developer, PHP Developer, Ethiopia, Web Development">
    <meta name="author" content="IFA Sanbato">
    <meta name="robots" content="index, follow">
    
    <!-- Open Graph Tags -->
    <meta property="og:title" content="<?php echo $pageTitle ?? SITE_NAME; ?>">
    <meta property="og:description" content="Software Engineering Student | Full Stack Developer">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo SITE_URL . $_SERVER['REQUEST_URI']; ?>">
    <meta property="og:image" content="<?php echo SITE_URL . '/images/og-image.jpg'; ?>">
    
    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo $pageTitle ?? SITE_NAME; ?>">
    <meta name="twitter:description" content="Software Engineering Student | Full Stack Developer">
    <meta name="twitter:image" content="<?php echo SITE_URL . '/images/og-image.jpg'; ?>">
    
    <title><?php echo $pageTitle ?? SITE_NAME; ?></title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="images/favicon.png">
    <link rel="apple-touch-icon" href="images/apple-touch-icon.png">
    
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Space+Grotesk:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- AOS Animation Library -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <!-- Swiper JS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/animations.css">
    <link rel="stylesheet" href="css/responsive.css">
    <link rel="stylesheet" href="css/dark-mode.css">
</head>
<body>

<!-- Loading Screen Animation -->
<div class="loading-screen" id="loadingScreen">
    <div class="loader">
        <div class="loader-circle"></div>
        <div class="loader-text">IFA</div>
    </div>
</div>

<?php include 'navbar.php'; ?>

<main>