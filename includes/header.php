<!-- 
    GlobeTrek Adventures - Header Section
    This section contains the top navigation bar of the website.
-->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GlobeTrek Adventures | Explore the World</title>
    
    <!-- Google Fonts: Poppins (Clean and modern typography) -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Custom CSS (Main stylesheet for the project) -->
    <link rel="stylesheet" href="css/style.css">
    
    <!-- Icons (Using FontAwesome for UI icons) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

<header class="main-header">
    <nav class="container">
        <!-- Logo Section -->
        <div class="logo">
            <a href="index.php"><h1>GlobeTrek <span>Adventures</span></h1></a>
        </div>
        
        <!-- Navigation Links -->
        <ul class="nav-links" id="navLinks">
            <li><a href="index.php">Home</a></li>
            <li><a href="about.php">About</a></li>
            <li><a href="packages.php">Packages</a></li>
            <li><a href="accommodation.php">Accommodation</a></li>
            <li><a href="transport.php">Transport</a></li>
            <li><a href="guides.php">Guides</a></li>
            <li><a href="contact.php">Contact</a></li>
            
            <?php 
            // Check if a user is currently logged in
            if(isset($_SESSION['user_id'])): 
            ?>
                <!-- Show different Dashboard links based on user role -->
                <?php if($_SESSION['role'] == 'admin'): ?>
                    <li><a href="admin-dashboard.php" class="btn-nav">Admin Panel</a></li>
                <?php elseif($_SESSION['role'] == 'staff'): ?>
                    <li><a href="staff-dashboard.php" class="btn-nav">Staff Panel</a></li>
                <?php else: ?>
                    <li><a href="customer-dashboard.php" class="btn-nav">Dashboard</a></li>
                <?php endif; ?>
                
                <!-- Logout icon link -->
                <li><a href="logout.php" class="logout-link"><i class="fas fa-sign-out-alt"></i></a></li>
            <?php else: ?>
                <!-- Show Login and Register links for guests -->
                <li><a href="login.php">Login</a></li>
                <li><a href="register.php" class="btn-register">Register</a></li>
            <?php endif; ?>
        </ul>
        
        <!-- Mobile Menu Toggle Button (Bars icon) -->
        <div class="menu-toggle" id="mobile-menu">
            <i class="fas fa-bars"></i>
        </div>
    </nav>
</header>

<main>
