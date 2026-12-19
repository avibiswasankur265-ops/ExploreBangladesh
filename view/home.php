<?php
include "../control/common.php";

$dashboard = "login.php";
if (isset($_SESSION["role"])) {
    if ($_SESSION["role"] == "Traveler") {
        $dashboard = "traveler/travelerdashboard.php";
    } elseif ($_SESSION["role"] == "Tour Guide") {
        $dashboard = "tourguide/guidedashboard.php";
    } elseif ($_SESSION["role"] == "Hotel & Restaurant Owner") {
        $dashboard = "business/businessdashboard.php";
    } elseif ($_SESSION["role"] == "Administrator") {
        $dashboard = "admin/admindashboard.php";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Explore Bangladesh | Discover your next journey</title>
    <link rel="stylesheet" href="../css/home.css">
</head>
<body>
    <header class="site-header">
        <div class="container header-inner">
            <a class="brand" href="home.php"><span>Explore</span> Bangladesh</a>
            <nav class="main-nav" aria-label="Main navigation">
                <a href="catalog.php?category=destinations">Destinations</a>
                <a href="catalog.php?category=businesses">Stays &amp; dining</a>
                <a href="catalog.php?category=tour_packages">Tours</a>
                <a href="catalog.php?category=travel_stories">Stories</a>
            </nav>
            <div class="account-nav">
                <?php if (isset($_SESSION["user_id"])) { ?>
                    <a class="button outline" href="<?php echo $dashboard; ?>">My dashboard</a>
                    <form method="post" action="../control/logout_control.php" novalidate onsubmit="return validateForm(this)"><input type="hidden" name="csrf" value="<?php echo htmlspecialchars($_SESSION["csrf"], ENT_QUOTES, "UTF-8"); ?>"><button class="button" type="submit">Logout</button></form>
                <?php } else { ?>
                    <a class="login-link" href="login.php">Log in</a><a class="button" href="register.php">Join now</a>
                <?php } ?>
            </div>
        </div>
    </header>
    <main>
        <section class="hero">
            <div class="container hero-content">
                <p class="hero-label">Discover your own country</p>
                <h1>Every journey starts<br class="desktop-break"> in Bangladesh.</h1>
                <p>From peaceful mountain valleys to the Bay of Bengal, find your next destination and the people who make it memorable.</p>
                <form class="hero-search" action="catalog.php" method="get">
                    <input type="hidden" name="category" value="all">
                    <label for="destination-search" class="sr-only">Search places or services</label>
                    <input id="destination-search" name="q" type="search" placeholder="Where would you like to go?">
                    <button type="submit" class="button">Explore now</button>
                </form>
            </div>
            <span class="hero-location">Sajek Valley, Bangladesh</span>
        </section>
        <div class="container">
            <section class="quick-links" aria-label="Browse by category">
                <a href="catalog.php?category=destinations"><span class="category-icon" aria-hidden="true">📍</span><span><strong>Destinations</strong><small>Find your next place</small></span></a>
                <a href="catalog.php?category=businesses"><span class="category-icon" aria-hidden="true">🏨</span><span><strong>Stays &amp; dining</strong><small>Hotels and restaurants</small></span></a>
                <a href="catalog.php?category=tour_packages"><span class="category-icon" aria-hidden="true">🧭</span><span><strong>Tour packages</strong><small>Explore with local guides</small></span></a>
                <a href="catalog.php?category=offers"><span class="category-icon" aria-hidden="true">🏷️</span><span><strong>Offers</strong><small>Find available deals</small></span></a>
            </section>
            <section class="destinations-section" id="destinations">
                <div class="section-heading"><div><h2>Where will you go next?</h2><p>Discover six of Bangladesh's remarkable destinations.</p></div><a class="text-link" href="catalog.php?category=destinations">View all destinations →</a></div>
                <div class="destination-grid">
                    <a class="destination-card" href="catalog.php?category=destinations&amp;q=Cox%27s%20Bazar">
                        <img src="../images/cox.jpeg" alt="Cox's Bazar" loading="lazy">
                        <div class="card-content"><span class="district">Cox's Bazar</span><h3>Cox's Bazar</h3><p>Golden beaches &amp; ocean views</p></div>
                    </a>
                    <a class="destination-card" href="catalog.php?category=destinations&amp;q=Sajek%20Valley">
                        <img src="../images/sajek.jpeg" alt="Sajek Valley" loading="lazy">
                        <div class="card-content"><span class="district">Rangamati</span><h3>Sajek Valley</h3><p>Clouds, hills &amp; peaceful mornings</p></div>
                    </a>
                    <a class="destination-card" href="catalog.php?category=destinations&amp;q=Sylhet">
                        <img src="../images/sylhet.jpeg" alt="Sylhet" loading="lazy">
                        <div class="card-content"><span class="district">Sylhet</span><h3>Sylhet</h3><p>Tea gardens &amp; green landscapes</p></div>
                    </a>
                    <a class="destination-card" href="catalog.php?category=destinations&amp;q=Bandarban">
                        <img src="../images/bandarban.jpg" alt="Bandarban" loading="lazy">
                        <div class="card-content"><span class="district">Bandarban</span><h3>Bandarban</h3><p>Mountain escapes</p></div>
                    </a>
                    <a class="destination-card" href="catalog.php?category=destinations&amp;q=Sundarbans">
                        <img src="../images/sundarbans.jpeg" alt="Sundarbans" loading="lazy">
                        <div class="card-content"><span class="district">Khulna</span><h3>Sundarbans</h3><p>Explore the mangrove forest</p></div>
                    </a>
                    <a class="destination-card" href="catalog.php?category=destinations&amp;q=Saint%20Martin%27s%20Island">
                        <img src="../images/saint.jpeg" alt="Saint Martin's Island" loading="lazy">
                        <div class="card-content"><span class="district">Cox's Bazar</span><h3>Saint Martin's Island</h3><p>Island shores &amp; clear water</p></div>
                    </a>
                </div>
            </section>
            <section class="join-section" id="join">
                <div class="section-heading"><div><h2>Be part of the journey</h2><p>Choose how you want to use Explore Bangladesh.</p></div></div>
                <div class="role-grid">
                    <article class="role-card traveler"><h3>Traveler</h3><p>Save destinations, save a wishlist and share your travel stories.</p><a href="traveler-register.php">Join as traveler →</a></article>
                    <article class="role-card business"><h3>Business owner</h3><p>Showcase your hotel, restaurant, services and offers.</p><a href="business-register.php">List your business →</a></article>
                    <article class="role-card guide"><h3>Tour guide</h3><p>Publish tour packages, photographs and local experiences.</p><a href="registration_tourguide.php">Become a guide →</a></article>
                    <article class="role-card admin"><h3>Administrator</h3><p>Manage destinations, platform users and approvals.</p><a href="admin-access-request.php">Request admin access →</a></article>
                </div>
            </section>
        </div>
    </main>
    <footer class="site-footer">
        <div class="container footer-inner"><div><strong>Explore Bangladesh</strong><p>Every district, every journey.</p></div><nav><a href="catalog.php?category=destinations">Destinations</a><a href="login.php">Account login</a><a href="register.php">Registration</a></nav></div>
    </footer>
    <script src="../js/form-validation.js"></script>
</body>
</html>
