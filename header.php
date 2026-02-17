<?php
// includes/header.php
// Start session if needed
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Get current page for active menu highlighting
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Peachy Nails Studio – Quezon City's premier Korean-style nail salon.">
    <meta name="keywords" content="Korean nail salon Quezon City, gel manicure, soft gel extensions, nail art">
    <meta name="author" content="Peachy Nails Studio">
    <title><?php echo $page_title ?? 'Peachy Nails Studio'; ?> | Korean-Style Nail Salon</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <style>
        /* Active menu highlighting */
        .nav-item.active .nav-link {
            color: var(--pink);
        }
        .nav-item.active .nav-link::after {
            width: 100%;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="navbar-logo">
            <i class="fas fa-nail-polish"></i>
            <span>Peachy Nails</span>
        </div>
        <div class="hamburger">
            <i class="fas fa-bars"></i>
        </div>
        <ul class="nav-menu">
            <li class="nav-item <?php echo $current_page == 'index.php' ? 'active' : ''; ?>">
                <a href="index.php" class="nav-link"><i class="fas fa-home"></i> Home</a>
            </li>
            <li class="nav-item <?php echo $current_page == 'services.php' ? 'active' : ''; ?>">
                <a href="services.php" class="nav-link"><i class="fas fa-spa"></i> Services</a>
            </li>
            <li class="nav-item <?php echo $current_page == 'pricing.php' ? 'active' : ''; ?>">
                <a href="pricing.php" class="nav-link"><i class="fas fa-tag"></i> Pricing</a>
            </li>
            <li class="nav-item <?php echo $current_page == 'hours.php' ? 'active' : ''; ?>">
                <a href="hours.php" class="nav-link"><i class="fas fa-clock"></i> Hours</a>
            </li>
            <li class="nav-item <?php echo $current_page == 'gallery.php' ? 'active' : ''; ?>">
                <a href="gallery.php" class="nav-link"><i class="fas fa-images"></i> Gallery</a>
            </li>
            <li class="nav-item <?php echo $current_page == 'booking.php' ? 'active' : ''; ?>">
                <a href="booking.php" class="nav-link"><i class="fas fa-calendar-check"></i> Book</a>
            </li>
            <li class="nav-item <?php echo $current_page == 'artist.php' ? 'active' : ''; ?>">
                <a href="artist.php" class="nav-link"><i class="fas fa-user"></i> Artist</a>
            </li>
            <li class="nav-item <?php echo $current_page == 'reviews.php' ? 'active' : ''; ?>">
                <a href="reviews.php" class="nav-link"><i class="fas fa-star"></i> Reviews</a>
            </li>
            <li class="nav-item <?php echo $current_page == 'policies.php' ? 'active' : ''; ?>">
                <a href="policies.php" class="nav-link"><i class="fas fa-file-alt"></i> Policies</a>
            </li>
            <li class="nav-item <?php echo $current_page == 'location.php' ? 'active' : ''; ?>">
                <a href="location.php" class="nav-link"><i class="fas fa-map-marker-alt"></i> Location</a>
            </li>
        </ul>
    </nav>