<?php include "../../control/business/mybusinesses_control.php"; ?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1"><title>My Businesses | Explore Bangladesh</title>
        <link rel="stylesheet" href="../../css/business.css">
        <link rel="stylesheet" href="../../css/image-upload.css">
</head>
    <body class="business-dashboard">
        <div class="layout">
            <?php include "businessnav.php"; ?>
            <main class="workspace">
                <header class="dash-head">
                    <div><p class="eyebrow">EXPLORE BANGLADESH / Hotel & Restaurant Owner</p>
                        <h1>My Businesses</h1>
                    </div><span class="account"><?php echo htmlspecialchars((string)$user["full_name"], ENT_QUOTES, "UTF-8"); ?></span>
                </header>
                <?php if (!empty($message)) { ?><p class="notice"><?php echo htmlspecialchars((string)$message, ENT_QUOTES, "UTF-8"); ?></p><?php } ?>
                <section class="panel">
                    <h2><?php echo $edit ? "Edit record" : "Add new record"; ?></h2>
                    <form method="post" action="" enctype="multipart/form-data" class="form-grid" novalidate onsubmit="return validateForm(this)"><input type="hidden" name="csrf" value="<?php echo htmlspecialchars((string)$_SESSION["csrf"], ENT_QUOTES, "UTF-8"); ?>"><input type="hidden" name="id" value="<?php echo htmlspecialchars((string)($row["id"] ?? ""), ENT_QUOTES, "UTF-8"); ?>">
                        <label>Business name <input type="text" data-maxlength="255" name="name" value="<?php echo htmlspecialchars((string)($row["name"] ?? ""), ENT_QUOTES, "UTF-8"); ?>" data-required="yes" onkeyup="return validateField(this)"><span class="field-error"><?php echo $nameError; ?></span>
                        </label>
                        <label>Business type <select name="category" data-required="yes" onchange="return validateField(this)"><option value="">Choose</option><?php foreach (array("Hotel","Resort","Restaurant","Other") as $option) { ?><option <?php if (($row["category"] ?? "") == $option) echo "selected"; ?>><?php echo htmlspecialchars((string)$option, ENT_QUOTES, "UTF-8"); ?></option><?php } ?></select><span class="field-error"><?php echo $categoryError; ?></span>
                        </label>
                        <label>District <select name="district" data-required="yes" onchange="return validateField(this)"><option value="">Choose</option><?php foreach (districts() as $option) { ?><option <?php if (($row["district"] ?? "") == $option) echo "selected"; ?>><?php echo htmlspecialchars((string)$option, ENT_QUOTES, "UTF-8"); ?></option><?php } ?></select><span class="field-error"><?php echo $districtError; ?></span>
                        </label>
                        <label>Address <textarea name="address" data-required="yes" onkeyup="return validateField(this)"><?php echo htmlspecialchars((string)($row["address"] ?? ""), ENT_QUOTES, "UTF-8"); ?></textarea><span class="field-error"><?php echo $addressError; ?></span>
                        </label>
                        <label>Contact number <input type="tel" data-pattern="01[3-9][0-9]{8}" name="contact_number" value="<?php echo htmlspecialchars((string)($row["contact_number"] ?? ""), ENT_QUOTES, "UTF-8"); ?>" data-required="yes" onkeyup="return validateField(this)"><span class="field-error"><?php echo $contactNumberError; ?></span>
                        </label>
                        <label>Business email <input type="text" data-email="yes" name="business_email" value="<?php echo htmlspecialchars((string)($row["business_email"] ?? ""), ENT_QUOTES, "UTF-8"); ?>"  onkeyup="return validateField(this)"><span class="field-error"><?php echo $businessEmailError; ?></span>
                        </label>
                        <label>Description <textarea name="description" data-required="yes" onkeyup="return validateField(this)"><?php echo htmlspecialchars((string)($row["description"] ?? ""), ENT_QUOTES, "UTF-8"); ?></textarea><span class="field-error"><?php echo $descriptionError; ?></span>
                        </label>
                        <label>Facilities <input type="text" data-maxlength="255" name="facilities" value="<?php echo htmlspecialchars((string)($row["facilities"] ?? ""), ENT_QUOTES, "UTF-8"); ?>"  onkeyup="return validateField(this)"><span class="field-error"><?php echo $facilitiesError; ?></span>
                        </label>
                        <label>Opening hours <input type="text" data-maxlength="255" name="hours" value="<?php echo htmlspecialchars((string)($row["hours"] ?? ""), ENT_QUOTES, "UTF-8"); ?>"  onkeyup="return validateField(this)"><span class="field-error"><?php echo $hoursError; ?></span>
                        </label>
                        <label>Photo <input type="file" name="image" accept="image/jpeg,image/png,image/webp,image/gif" onchange="return validateField(this)">
                            <?php if (!empty($row["image"])) { ?><img class="current-photo" src="<?php echo htmlspecialchars(imageUrl($row["image"]), ENT_QUOTES, "UTF-8"); ?>" alt="Current photo"><small>Leave the file empty to keep your current photo.</small><?php } ?><small>Optional. JPG, PNG, GIF or WEBP, up to 8 MB.</small>
                        </label>
                        <label>Room types<input type="text" name="room_types" value="<?php echo htmlspecialchars((string)($row["room_types"] ?? ""), ENT_QUOTES, "UTF-8"); ?>" onkeyup="return validateField(this)">
                        </label>
                        <label>Estimated nightly price (BDT)<input type="text" data-number="yes" inputmode="decimal" name="night_price" data-min="0" data-max="999999999" data-step="0.01" value="<?php echo htmlspecialchars((string)($row["night_price"] ?? 0), ENT_QUOTES, "UTF-8"); ?>" onkeyup="return validateField(this)">
                        </label>
                        <label>Cuisine<input type="text" name="cuisine" value="<?php echo htmlspecialchars((string)($row["cuisine"] ?? ""), ENT_QUOTES, "UTF-8"); ?>" onkeyup="return validateField(this)">
                        </label>
                        <label>Average food cost (BDT)<input type="text" data-number="yes" inputmode="decimal" name="food_cost" data-min="0" data-max="999999999" data-step="0.01" value="<?php echo htmlspecialchars((string)($row["food_cost"] ?? 0), ENT_QUOTES, "UTF-8"); ?>" onkeyup="return validateField(this)">
                        </label>
                        <label>Additional photo<input type="file" name="additional_image" accept="image/jpeg,image/png,image/webp,image/gif" onchange="return validateField(this)">
                            <?php if (!empty($row["additional_image"])) { ?><img class="current-photo" src="<?php echo htmlspecialchars(imageUrl($row["additional_image"]), ENT_QUOTES, "UTF-8"); ?>" alt="Current photo"><small>Leave the file empty to keep your current photo.</small><?php } ?>
                        </label>
                        <div class="form-actions"><input type="submit" name="<?php echo $edit ? 'update' : 'submit'; ?>" value="<?php echo $edit ? 'Save changes' : 'Add record'; ?>"> <?php if ($edit) { ?><a class="button secondary" href="mybusinesses.php">Cancel</a>
                            <?php } ?>
                        </div>
                    </form>
                </section>
                <section class="panel">
                    <h2>Saved records</h2><?php if ($result->num_rows == 0) { ?><p class="muted">No records yet.</p>
                    <?php } ?>
                    <div class="records">
                        <?php while ($row = $result->fetch_assoc()) { ?><article class="record">
                            <p><strong>Business name:</strong> <?php echo htmlspecialchars((string)$row["name"], ENT_QUOTES, "UTF-8"); ?></p>
                            <p><strong>Business type:</strong> <?php echo htmlspecialchars((string)$row["category"], ENT_QUOTES, "UTF-8"); ?></p>
                            <p><strong>District:</strong> <?php echo htmlspecialchars((string)$row["district"], ENT_QUOTES, "UTF-8"); ?></p>
                            <p><strong>Address:</strong> <?php echo htmlspecialchars((string)$row["address"], ENT_QUOTES, "UTF-8"); ?></p>
                            <p><strong>Contact number:</strong> <?php echo htmlspecialchars((string)$row["contact_number"], ENT_QUOTES, "UTF-8"); ?></p>
                            <p><strong>Business email:</strong> <?php echo htmlspecialchars((string)$row["business_email"], ENT_QUOTES, "UTF-8"); ?></p>
                            <p><strong>Description:</strong> <?php echo htmlspecialchars((string)$row["description"], ENT_QUOTES, "UTF-8"); ?></p>
                            <p><strong>Facilities:</strong> <?php echo htmlspecialchars((string)$row["facilities"], ENT_QUOTES, "UTF-8"); ?></p>
                            <p><strong>Opening hours:</strong> <?php echo htmlspecialchars((string)$row["hours"], ENT_QUOTES, "UTF-8"); ?></p>
                            <img class="record-image" src="<?php echo htmlspecialchars(imageUrl($row["image"]), ENT_QUOTES, "UTF-8"); ?>" alt="Record image">
                            <p>Room types: <?php echo htmlspecialchars((string)$row["room_types"], ENT_QUOTES, "UTF-8"); ?> · Nightly estimate: <?php echo htmlspecialchars((string)$row["night_price"], ENT_QUOTES, "UTF-8"); ?> BDT</p><p>Cuisine: <?php echo htmlspecialchars((string)$row["cuisine"], ENT_QUOTES, "UTF-8"); ?> · Food estimate: <?php echo htmlspecialchars((string)$row["food_cost"], ENT_QUOTES, "UTF-8"); ?> BDT</p><?php if ($row["additional_image"]) { ?><img class="record-image" src="<?php echo htmlspecialchars(imageUrl($row["additional_image"]), ENT_QUOTES, "UTF-8"); ?>" alt="Additional business photo">
                            <?php } ?>
                            <div class="actions"><a class="button edit" href="?edit=<?php echo $row["id"]; ?>">Edit</a>
                                <form method="post" action="" onsubmit="return confirm('Delete this record?')" novalidate><input type="hidden" name="csrf" value="<?php echo htmlspecialchars((string)$_SESSION["csrf"], ENT_QUOTES, "UTF-8"); ?>"><input type="hidden" name="id" value="<?php echo $row["id"]; ?>"><button class="danger" name="delete" type="submit">Delete</button>
                                </form>
                            </div>
                        </article>
                        <?php } ?>
                    </div>
                </section>
            </main>
        </div>
        <script src="../../js/business.js">
        </script>
        <script src="../../js/image-upload.js"></script>
    <script src="../../js/form-validation.js"></script>
</body>
</html>
