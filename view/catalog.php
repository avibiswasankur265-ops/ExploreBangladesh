<?php include "../control/catalog_control.php"; ?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1"><title>Explore destinations and services</title><?php if ($isTraveler) { ?><link rel="stylesheet" href="../css/traveler-dashboard.css"><?php } else { ?><link rel="stylesheet" href="../css/dashboard.css"><?php } ?><link rel="stylesheet" href="../css/catalog.css">
    </head>
    <body class="<?php if ($isTraveler) echo 'traveler-dashboard'; ?>">
        <div class="<?php echo $isTraveler ? 'layout' : 'public-layout'; ?>">
            <?php if ($isTraveler) include "traveler/travelernav.php"; ?>
            <main class="workspace">
                <header class="catalog-header">
                    <div><a class="catalog-brand" href="home.php">Explore Bangladesh</a><h1>Discover Bangladesh</h1><p>Find a destination, a place to stay, a local tour or a travel story.</p></div>
                    <div class="catalog-account"><a class="button secondary" href="home.php">Home</a><?php if (!$isTraveler) { ?><a class="button" href="<?php echo isset($_SESSION["user_id"]) ? "home.php" : "login.php"; ?>"><?php echo isset($_SESSION["user_id"]) ? "My account" : "Log in"; ?></a><?php } ?></div>
                </header>
                <div class="catalog-controls">
                    <form action="catalog.php" method="get" class="catalog-search">
                        <input type="hidden" name="category" id="catalog-category" value="all">
                        <label for="catalog-search">Search listings</label>
                        <div><input type="search" id="catalog-search" name="q" placeholder="Search destination, district, hotel or tour..." value="<?php echo htmlspecialchars($keyword, ENT_QUOTES, "UTF-8"); ?>"><button type="submit">Search</button></div>
                    </form>
                    <nav class="catalog-nav" aria-label="Listing categories">
                        <a href="#destinations" data-category="destinations">Destinations</a>
                        <a href="#businesses" data-category="businesses">Hotels &amp; restaurants</a>
                        <a href="#offers" data-category="offers">Offers</a>
                        <a href="#tour_packages" data-category="tour_packages">Tour packages</a>
                        
                        <a href="#guide_posts" data-category="guide_posts">Guide updates</a>
                        <a href="#travel_stories" data-category="travel_stories">Travel stories</a>
                        <a href="#all" data-category="all">All</a>
                    </nav>
                    <p id="catalog-count" aria-live="polite"></p>
                </div>
                <?php if ($isTraveler) { ?>
                <details class="catalog-live"><summary>Search destinations in the database (live)</summary>
                    <label for="keyword">Destination or district</label><input id="keyword" onkeyup="searchDestinations()" placeholder="Search destination or district">
                    <div id="search-result" aria-live="polite"></div>
                </details>
                <?php } ?>
                <p id="catalog-empty" class="catalog-empty" hidden>No matching listings. Try another word or choose a different category. Newly registered service providers must be approved by an administrator to appear here.</p>
                <section class="panel catalog-section" id="destinations">
                    <h2>Destinations</h2>
                    <?php if ($destinations->num_rows==0) echo "<p>No records available yet.</p>"; ?>
                    <div class="records">
                        <?php while ($row=$destinations->fetch_assoc()) { ?>
                        <article class="record"><img class="record-image" src="<?php echo htmlspecialchars(imageUrl($row["image"]), ENT_QUOTES, "UTF-8"); ?>" alt="Listing photograph or placeholder" loading="lazy"><h3><?php echo htmlspecialchars((string)$row["name"], ENT_QUOTES, "UTF-8"); ?></h3><p><strong>District:</strong> <?php echo htmlspecialchars((string)($row["district"] ?? ""), ENT_QUOTES, "UTF-8"); ?></p><p><strong>Description:</strong> <?php echo htmlspecialchars((string)($row["description"] ?? ""), ENT_QUOTES, "UTF-8"); ?></p><?php if ($isTraveler) { ?><a class="button" href="traveler/travelerwishlist.php">Add to wishlist</a>
                            <?php } ?>
                        </article>
                        <?php } ?>
                    </div>
                </section>
                <section class="panel catalog-section" id="businesses">
                    <h2>Hotels & Restaurants</h2>
                    <?php if ($businesses->num_rows==0) echo "<p>No records available yet.</p>"; ?>
                    <div class="records">
                        <?php while ($row=$businesses->fetch_assoc()) { ?>
                        <article class="record"><img class="record-image" src="<?php echo htmlspecialchars(imageUrl($row["image"]), ENT_QUOTES, "UTF-8"); ?>" alt="Listing photograph or placeholder" loading="lazy"><h3><?php echo htmlspecialchars((string)$row["name"], ENT_QUOTES, "UTF-8"); ?></h3><p><strong>Category:</strong> <?php echo htmlspecialchars((string)($row["category"] ?? ""), ENT_QUOTES, "UTF-8"); ?></p><p><strong>District:</strong> <?php echo htmlspecialchars((string)($row["district"] ?? ""), ENT_QUOTES, "UTF-8"); ?></p><p><strong>Address:</strong> <?php echo htmlspecialchars((string)($row["address"] ?? ""), ENT_QUOTES, "UTF-8"); ?></p><p><strong>Description:</strong> <?php echo htmlspecialchars((string)($row["description"] ?? ""), ENT_QUOTES, "UTF-8"); ?></p><details class="listing-details"><summary>Business details</summary>
                            <?php if ($row["category"] == "Hotel" || $row["category"] == "Resort") { ?>
                                <p><strong>Room types:</strong> <?php echo htmlspecialchars($row["room_types"] ?? "", ENT_QUOTES, "UTF-8"); ?></p>
                                <p><strong>Nightly estimate:</strong> <?php echo htmlspecialchars($row["night_price"] ?? "0", ENT_QUOTES, "UTF-8"); ?> BDT</p>
                            <?php } elseif ($row["category"] == "Restaurant") { ?>
                                <p><strong>Cuisine:</strong> <?php echo htmlspecialchars($row["cuisine"] ?? "", ENT_QUOTES, "UTF-8"); ?></p>
                                <p><strong>Average food cost:</strong> <?php echo htmlspecialchars($row["food_cost"] ?? "0", ENT_QUOTES, "UTF-8"); ?> BDT</p>
                            <?php } ?><p><strong>Contact number:</strong> <?php echo htmlspecialchars((string)($row["contact_number"] ?? ""), ENT_QUOTES, "UTF-8"); ?></p><p><strong>Business email:</strong> <?php echo htmlspecialchars((string)($row["business_email"] ?? ""), ENT_QUOTES, "UTF-8"); ?></p><p><strong>Facilities:</strong> <?php echo htmlspecialchars((string)($row["facilities"] ?? ""), ENT_QUOTES, "UTF-8"); ?></p><p><strong>Hours:</strong> <?php echo htmlspecialchars((string)($row["hours"] ?? ""), ENT_QUOTES, "UTF-8"); ?></p><?php if (!empty($row["additional_image"])) { ?><img class="record-image additional-photo" src="<?php echo htmlspecialchars(imageUrl($row["additional_image"]), ENT_QUOTES, "UTF-8"); ?>" alt="Additional business photo" loading="lazy"><?php } ?></details>
                        </article>
                        <?php } ?>
                    </div>
                </section>
                <section class="panel catalog-section" id="offers">
                    <h2>Active Offers</h2>
                    <?php if ($offers->num_rows==0) echo "<p>No records available yet.</p>"; ?>
                    <div class="records">
                        <?php while ($row=$offers->fetch_assoc()) { ?>
                        <article class="record">
                            <h3><?php echo htmlspecialchars((string)$row["title"], ENT_QUOTES, "UTF-8"); ?></h3><p><strong>Business name:</strong> <?php echo htmlspecialchars((string)($row["business_name"] ?? ""), ENT_QUOTES, "UTF-8"); ?></p><p><strong>Description:</strong> <?php echo htmlspecialchars((string)($row["description"] ?? ""), ENT_QUOTES, "UTF-8"); ?></p><p><strong>Original price:</strong> <?php echo htmlspecialchars((string)($row["original_price"] ?? ""), ENT_QUOTES, "UTF-8"); ?> BDT</p><p><strong>Discount:</strong> <?php echo htmlspecialchars((string)($row["discount"] ?? ""), ENT_QUOTES, "UTF-8"); ?></p><p><strong>Discounted price:</strong> <?php echo htmlspecialchars((string)($row["discounted_price"] ?? ""), ENT_QUOTES, "UTF-8"); ?> BDT</p><p><strong>End date:</strong> <?php echo htmlspecialchars((string)($row["end_date"] ?? ""), ENT_QUOTES, "UTF-8"); ?></p>
                        </article>
                        <?php } ?>
                    </div>
                </section>
                <section class="panel catalog-section" id="tour_packages">
                    <h2>Tour Packages</h2>
                    <?php if ($tour_packages->num_rows==0) echo "<p>No records available yet.</p>"; ?>
                    <div class="records">
                        <?php while ($row=$tour_packages->fetch_assoc()) { ?>
                        <article class="record"><img class="record-image" src="<?php echo htmlspecialchars(imageUrl($row["image"]), ENT_QUOTES, "UTF-8"); ?>" alt="Listing photograph or placeholder" loading="lazy"><h3><?php echo htmlspecialchars((string)$row["title"], ENT_QUOTES, "UTF-8"); ?></h3><p><strong>Full name:</strong> <?php echo htmlspecialchars((string)($row["full_name"] ?? ""), ENT_QUOTES, "UTF-8"); ?></p><p><strong>Destination:</strong> <?php echo htmlspecialchars((string)($row["destination"] ?? ""), ENT_QUOTES, "UTF-8"); ?></p><p><strong>District:</strong> <?php echo htmlspecialchars((string)($row["district"] ?? ""), ENT_QUOTES, "UTF-8"); ?></p><p><strong>Description:</strong> <?php echo htmlspecialchars((string)($row["description"] ?? ""), ENT_QUOTES, "UTF-8"); ?></p><p><strong>Duration:</strong> <?php echo htmlspecialchars((string)($row["duration"] ?? ""), ENT_QUOTES, "UTF-8"); ?></p><p><strong>Price:</strong> <?php echo htmlspecialchars((string)($row["price"] ?? ""), ENT_QUOTES, "UTF-8"); ?> BDT</p><p><strong>Available date:</strong> <?php echo htmlspecialchars((string)($row["available_date"] ?? ""), ENT_QUOTES, "UTF-8"); ?></p>
                        </article>
                        <?php } ?>
                    </div>
                </section>
                
                <section class="panel catalog-section" id="guide_posts">
                    <h2>Guide Updates</h2>
                    <?php if ($guide_posts->num_rows==0) echo "<p>No records available yet.</p>"; ?>
                    <div class="records">
                        <?php while ($row=$guide_posts->fetch_assoc()) { ?>
                        <article class="record"><img class="record-image" src="<?php echo htmlspecialchars(imageUrl($row["image"]), ENT_QUOTES, "UTF-8"); ?>" alt="Listing photograph or placeholder" loading="lazy"><h3><?php echo htmlspecialchars((string)$row["title"], ENT_QUOTES, "UTF-8"); ?></h3><p><strong>Full name:</strong> <?php echo htmlspecialchars((string)($row["full_name"] ?? ""), ENT_QUOTES, "UTF-8"); ?></p><p><strong>Description:</strong> <?php echo htmlspecialchars((string)($row["description"] ?? ""), ENT_QUOTES, "UTF-8"); ?></p>
                        </article>
                        <?php } ?>
                    </div>
                </section>
                <section class="panel catalog-section" id="travel_stories">
                    <h2>Travel Stories</h2>
                    <?php if ($travel_stories->num_rows==0) echo "<p>No records available yet.</p>"; ?>
                    <div class="records">
                        <?php while ($row=$travel_stories->fetch_assoc()) { ?>
                        <article class="record"><img class="record-image" src="<?php echo htmlspecialchars(imageUrl($row["image"]), ENT_QUOTES, "UTF-8"); ?>" alt="Listing photograph or placeholder" loading="lazy"><h3><?php echo htmlspecialchars((string)$row["title"], ENT_QUOTES, "UTF-8"); ?></h3><p><strong>Full name:</strong> <?php echo htmlspecialchars((string)($row["full_name"] ?? ""), ENT_QUOTES, "UTF-8"); ?></p><p><strong>Description:</strong> <?php echo htmlspecialchars((string)($row["description"] ?? ""), ENT_QUOTES, "UTF-8"); ?></p>
                        </article>
                        <?php } ?>
                    </div>
                </section>
            </main>
        </div>
        <script src="../js/traveler.js">
        </script>
            <script src="../js/catalog.js"></script>
        <script src="../js/image-upload.js"></script>
</body>
</html>
