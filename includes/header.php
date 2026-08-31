<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Alleem Clubs</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces&family=Inter&display=swap" rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="assets/css/bootstrap.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<?php
    // Grabs the current file name (e.g. "about-us.php") so we can
    // mark the matching nav link as active. Works from any page
    // that includes this header.
    $current_page = basename($_SERVER['PHP_SELF']);

    function nav_active($page, $current_page) {
        return $page === $current_page ? ' active' : '';
    }
?>

<!-- Header / Navbar -->
<header>
    <nav class="navbar navbar-expand-lg">

        <div class="container">

            <!-- Logo -->
            <a class="navbar-brand" href="index.php">
                <img 
                    src="assets/images/logo.png" 
                    alt="Alleem Clubs"
                    class="img-fluid"
                >
            </a>

            <!-- Mobile Menu Button -->
            <button 
                class="navbar-toggler" 
                type="button" 
                data-bs-toggle="collapse" 
                data-bs-target="#mainNavbar"
                aria-controls="mainNavbar"
                aria-expanded="false"
                aria-label="Toggle navigation"
            >
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Navigation -->
            <div class="collapse navbar-collapse" id="mainNavbar">

                <ul class="navbar-nav mx-auto mb-2 mb-lg-0">

                    <li class="nav-item">
                        <a class="nav-link<?php echo nav_active('index.php', $current_page); ?>" href="index.php">
                            Home
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link<?php echo nav_active('about-us.php', $current_page); ?>" href="about-us.php">
                            About
                        </a>
                    </li>

                    <li class="nav-item dropdown">
                        <a 
                            class="nav-link dropdown-toggle<?php echo nav_active('clubs.php', $current_page); ?>" 
                            href="clubs.php" 
                            id="clubsDropdown"
                            role="button" 
                            data-bs-toggle="dropdown" 
                            aria-expanded="false"
                        >
                            The Clubs
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="clubsDropdown">
                            <li><a class="dropdown-item" href="alleem-kindness-revolution-club.php">Alleem Kindness Revolution Club</a></li>
                            <li><a class="dropdown-item" href="book-club.php">Book Club</a></li>
                            <li><a class="dropdown-item" href="leadership-management-club.php">Leadership &amp; Management Club</a></li>
                            <li><a class="dropdown-item" href="professionals-club.php">Professionals Club</a></li>
                            <li><a class="dropdown-item" href="project-management-club.php">Project Management Club</a></li>
                            <li><a class="dropdown-item" href="research-development-club.php">Research &amp; Development Club</a></li>
                            <li><a class="dropdown-item" href="sustainable-development-club.php">Sustainable Development Club</a></li>
                            <li><a class="dropdown-item" href="womens-club.php">Women's Club</a></li>
                        </ul>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link<?php echo nav_active('moments.php', $current_page); ?>" href="moments.php">
                            Moments
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link<?php echo nav_active('contact.php', $current_page); ?>" href="contact.php">
                            Contact
                        </a>
                    </li>

                </ul>

                <!-- CTA -->
                <div class="d-flex">
                    <a href="contact.php" class="btn btn-primary">
                        Be Engaged
                    </a>
                </div>

            </div>

        </div>

    </nav>
</header>