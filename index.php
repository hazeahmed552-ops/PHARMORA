<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MediFind | Find Medicine Near You</title>
    <link rel="stylesheet" href="h.css">
    <script src="h.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
<header class="navbar">
    <a href="index.php" class="logo">
        <i class="fa-solid fa-heart-pulse"></i>
        Medi<span>Find</span>
    </a>
  <nav>
    <a href="index.php" class="active">Home</a>
    <a href="#how-it-works">How It Works</a>
    <a href="#about">About Us</a>
    <a href="login.php" class="pharmacy-login">
        Pharmacy Login
    </a>
</nav>
    <div class="nav-actions">
        <a href="login.php" class="login-btn">Login</a>
        <a href="#search" class="nav-search">Find Medicine</a>
    </div>
</header>
<section class="hero">
    <div class="hero-content">
        <div class="hero-tag">
            <i class="fa-solid fa-shield-heart"></i>
            Healthcare Made Easier
        </div>
        <h1>
            Find Your Medicine.
            <span>Find Your Nearest Pharmacy.</span>
        </h1>
        <p>
            Search for the medicines you need and discover
            nearby pharmacies where they are available.
            Fast, simple and convenient.
        </p> 
        <div class="hero-buttons">
            <a href="#search" class="primary-btn">
                Find Medicine
                <i class="fa-solid fa-arrow-right"></i>
            </a>
            <a href="#how-it-works" class="secondary-btn">
                  Learn More
            </a>
        </div>
        <div class="hero-stats">
            <div>
                <h3>Easy</h3>
                <p>Medicine Search</p>
            </div>
            <div>
                <h3>Nearby</h3>
                <p>Pharmacy Finder</p>
            </div>
            <div>
                <h3>Fast</h3>
                <p>Results</p>
            </div>
        </div>
    </div>
    <div class="hero-visual">
        <div class="medical-card">
            <div class="medical-icon">
                <i class="fa-solid fa-capsules"></i>
            </div>
            <h3>Healthcare at Your Fingertips</h3>
            <p>
                Find available medicines
                without visiting multiple pharmacies.
            </p>
            <div class="medical-bottom">
                <i class="fa-solid fa-location-dot"></i>
                Find pharmacies near you
            </div>
        </div>
        <div class="floating-icon icon-one">
            <i class="fa-solid fa-plus"></i>
        </div>
        <div class="floating-icon icon-two">
            <i class="fa-solid fa-heart-pulse"></i>
        </div>
    </div>
</section>
<section class="search-section" id="search">
    <div class="section-heading">
        <span class="small-title">MEDICINE SEARCH</span>
        <h2>What Medicine Do You Need?</h2>
        <p>
            Enter the medicine name and find pharmacies
            that have it in stock.
        </p>
    </div>
    <form action="search.php" method="GET" class="medicine-search">
        <div class="input-wrapper">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input
                type="text"
                name="medicine"
                placeholder="Search medicine name..."
                required
            >
        </div>
        <button type="submit">
            Search Medicine
            <i class="fa-solid fa-arrow-right"></i>
        </button>
    </form>
    <p class="search-note">
        <i class="fa-solid fa-circle-info"></i>
        Search results depend on pharmacy inventory updates.
    </p>
</section>
<section class="how-section" id="how-it-works">
    <div class="section-heading">
        <span class="small-title">SIMPLE PROCESS</span>
        <h2>How MediFind Works</h2>
        <p>
            Finding your medicine has never been easier.
        </p>
    </div>
    <div class="steps">
        <div class="step-card">
            <div class="step-icon">
                <i class="fa-solid fa-magnifying-glass"></i>
            </div>
            <span class="step-number">01</span>
            <h3>Search Medicine</h3>
            <p>
            Enter the name of the medicine
            you are looking for.
            </p>
        </div>
        <div class="step-card">
            <div class="step-icon">
                <i class="fa-solid fa-location-dot"></i>
            </div>
            <span class="step-number">02</span>
            <h3>Find Nearby Pharmacies</h3>
            <p>
            Discover pharmacies near your
            selected location.
            </p>
        </div>
        <div class="step-card">
            <div class="step-icon">
                <i class="fa-solid fa-pills"></i>
            </div>
            <span class="step-number">03</span>
            <h3>Check Availability</h3>
            <p>
                Compare availability and prices
            before visiting.
            </p>
        </div>
    </div>
</section>
<section class="about-section" id="about">
    <div class="about-content">
        <span class="small-title">ABOUT MEDIFIND</span>
        <h2>
            Making Medicine
            <span>More Accessible.</span>
        </h2>
        <p>
            MediFind connects customers with pharmacies
            to make finding available medicines easier.
            Our goal is to save time and simplify the
            medicine search experience.
        </p>
        <a href="#search" class="primary-btn">
            Start Searching
            <i class="fa-solid fa-arrow-right"></i>
        </a>
    </div>
    <div class="about-visual">
        <i class="fa-solid fa-staff-snake"></i>
        <i class="fa-solid fa-heart-pulse"></i>
        <i class="fa-solid fa-capsules"></i>
    </div>
</section>
<footer>
    <div class="footer-logo">
        <i class="fa-solid fa-heart-pulse"></i>
        Medi<span>Find</span>
    </div>
    <p>
        Helping you find the medicine you need.
    </p>
    <div class="footer-bottom">
        © 2026 MediFind. All Rights Reserved.
    </div>
</footer>
</body>
</html>
