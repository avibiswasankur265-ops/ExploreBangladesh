<?php include "../../control/business/businessdashboard_control.php"; ?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1"><title>Dashboard | Explore Bangladesh</title>
        <link rel="stylesheet" href="../../css/business.css">
    </head>
    <body class="business-dashboard">
        <div class="layout">
            <?php include "businessnav.php"; ?>
            <main class="workspace">
                <header class="dash-head">
                    <div><p class="eyebrow">EXPLORE BANGLADESH / Hotel & Restaurant Owner</p>
                        <h1>Business Dashboard</h1>
                    </div><span class="account"><?php echo htmlspecialchars((string)$user["full_name"], ENT_QUOTES, "UTF-8"); ?></span>
                </header>
                <?php if (!empty($message)) { ?><p class="notice"><?php echo htmlspecialchars((string)$message, ENT_QUOTES, "UTF-8"); ?></p><?php } ?>
                <section class="welcome"><p class="eyebrow">BUSINESS MANAGEMENT</p>
                    <h2>Welcome, <?php echo htmlspecialchars((string)$user["full_name"], ENT_QUOTES, "UTF-8"); ?>.</h2><p>Manage your properties, services and promotions in one place.</p><p class="status">Verification: <?php echo htmlspecialchars((string)$user["verified"], ENT_QUOTES, "UTF-8"); ?></p>
                </section>
                <div class="stats"><a class="stat" href="mybusinesses.php"><span>My Businesses</span><strong><?php echo $businessesCount; ?></strong><small>Manage →</small></a><a class="stat" href="businessoffers.php"><span>Active offers</span><strong><?php echo $activeOffers; ?></strong><small>Manage →</small></a>
                </div>
                <section class="panel">
                    <h2>Your businesses</h2>
                    <div class="records">
                        <?php while ($row=$businessResult->fetch_assoc()) { ?>
                        <article class="record"><img class="record-image" src="<?php echo htmlspecialchars(imageUrl($row["image"]), ENT_QUOTES, "UTF-8"); ?>" alt="Business photo"><h3><?php echo htmlspecialchars((string)$row["name"], ENT_QUOTES, "UTF-8"); ?></h3><p><?php echo htmlspecialchars((string)$row["category"], ENT_QUOTES, "UTF-8"); ?> · <?php echo htmlspecialchars((string)$row["district"], ENT_QUOTES, "UTF-8"); ?></p><p><?php echo htmlspecialchars((string)$row["description"], ENT_QUOTES, "UTF-8"); ?></p><a class="button" href="mybusinesses.php?edit=<?php echo $row["id"]; ?>">Manage listing</a>
                        </article>
                        <?php } ?>
                    </div><p><a class="button" href="mybusinesses.php">Add a business</a></p>
                </section>
                <section class="panel">
                    <h2>My quick shortcut</h2>
                    <form action="" method="post" class="form-grid" novalidate onsubmit="return validateForm(this)">
                        <input type="hidden" name="csrf" value="<?php echo htmlspecialchars($_SESSION["csrf"], ENT_QUOTES, "UTF-8"); ?>">
                        <label>Preferred page
                            <select name="shortcut" onchange="return validateField(this)">
                                <option value="mybusinesses.php" <?php if ($shortcut == "mybusinesses.php") echo "selected"; ?>>My businesses</option>
                                <option value="businessoffers.php" <?php if ($shortcut == "businessoffers.php") echo "selected"; ?>>Special offers</option>
                                
                            </select>
                        </label>
                        <div class="form-actions"><input type="submit" name="save_preference" value="Save preference">
                            <a class="button secondary" href="<?php echo htmlspecialchars($shortcut, ENT_QUOTES, "UTF-8"); ?>">Open saved page</a>
                        </div>
                    </form>
                </section>
            </main>
        </div>
        <script src="../../js/business.js">
        </script>
        <script src="../../js/image-upload.js"></script>
    <script src="../../js/form-validation.js"></script>
</body>
</html>
