<?php include "../control/business/business_registration_control.php"; ?>
<!DOCTYPE html>
<html>
    <head>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Explore Bangladesh | Business Registration</title>
        <link rel="stylesheet" href="../css/style_login&amp;buisness.css">
        <link rel="stylesheet" href="../css/forms.css">
        <link rel="stylesheet" href="../css/image-upload.css">
</head>
    <body>
        <header class="site-header compact-header">
            <div class="container">
                <h1 id="main-heading">Business Registration</h1>
                <p class="tagline">Help travellers discover your hotel, resort, or restaurant.</p>
            </div>
        </header>

        <main class="container form-page">
            <section class="form-intro">
                <p >BUSINESS PARTNERS</p>
                <h2>Register your tourism business</h2>
                <p>Fill in the information below. Complete the sections that are relevant to your business type.</p>
            </section>

            <form  action="" method="post" enctype="multipart/form-data" class="registration-form" id="business-form" novalidate onsubmit="return validateForm(this)">
                <input type="hidden" name="csrf" value="<?php echo htmlspecialchars((string)$_SESSION["csrf"], ENT_QUOTES, "UTF-8"); ?>">
                <fieldset class="form-section">
                    <legend>01 · Owner Information</legend>
                    <div class="form-grid">
                        <div class="form-field">
                            <label for="owner-name">Owner's Full Name *</label><input type="text" id="owner-name" name="owner_name" data-required="yes" value="<?php echo htmlspecialchars((string)(($_POST["owner_name"] ?? "")), ENT_QUOTES, "UTF-8"); ?>" placeholder="Enter your full name" onkeyup="return validateField(this)"><span id="owner-name-error" class="validation-message"><?php echo $nameError; ?></span>
                        </div>
                        <div class="form-field">
                            <label for="owner-email">Email Address *</label><input type="text" data-email="yes" id="owner-email" name="owner_email" data-required="yes" value="<?php echo htmlspecialchars((string)(($_POST["owner_email"] ?? "")), ENT_QUOTES, "UTF-8"); ?>" placeholder="you@example.com" onkeyup="return validateField(this)"><span id="owner-email-error" class="validation-message"><?php echo $emailError; ?></span>
                        </div>
                        <div class="form-field">
                            <label for="owner-phone">Phone Number *</label><input type="tel" id="owner-phone" name="owner_phone" data-required="yes" value="<?php echo htmlspecialchars((string)(($_POST["owner_phone"] ?? "")), ENT_QUOTES, "UTF-8"); ?>" placeholder="01XXXXXXXXX" onkeyup="return validateField(this)"><span id="owner-phone-error" class="validation-message"><?php echo $phoneError; ?></span>
                        </div>
                        <div class="form-field">
                            <label for="password">Password *</label><input type="password" id="password" name="password" data-required="yes" placeholder="Create a password" onkeyup="return validateField(this)"><span id="business-password-error" class="validation-message"><?php echo $passwordError; ?></span>
                        </div>
                        <div class="form-field">
                            <label for="confirm-password">Confirm Password *</label><input type="password" id="confirm-password" name="confirm_password" data-required="yes" placeholder="Enter password again" onkeyup="return validateField(this)"><span id="confirm-password-error" class="validation-message"><?php echo $confirmError; ?></span>
                        </div>
                    </div>
                </fieldset>

                <fieldset class="form-section">
                    <legend>02 · Business Information</legend>
                    <div class="form-grid">
                        <div class="form-field">
                            <label for="business-name">Business Name *</label><input type="text" id="business-name" name="business_name" data-minlength="3" data-required="yes" value="<?php echo htmlspecialchars((string)(($_POST["business_name"] ?? "")), ENT_QUOTES, "UTF-8"); ?>" placeholder="Enter your business name" onkeyup="return validateField(this)"><span id="business-name-error" class="validation-message"><?php echo $businessNameError; ?></span>
                        </div>
                        <div class="form-field">
                            <label for="business-type">Business Type *</label><select id="business-type" name="business_type" data-required="yes" onchange="return validateField(this)"><option value="">Choose business type</option><option<?php if (($_POST["business_type"] ?? "") == "Hotel") echo " selected"; ?>>Hotel</option><option<?php if (($_POST["business_type"] ?? "") == "Resort") echo " selected"; ?>>Resort</option><option<?php if (($_POST["business_type"] ?? "") == "Restaurant") echo " selected"; ?>>Restaurant</option><option<?php if (($_POST["business_type"] ?? "") == "Other") echo " selected"; ?>>Other</option></select><span id="business-type-error" class="validation-message"><?php echo $businessTypeError; ?></span>
                        </div>
                        <div class="form-field full-width">
                            <label for="address">Business Address *</label><textarea id="address" name="address" data-minlength="8" data-required="yes" rows="3" placeholder="House, road, area, or nearby landmark" onkeyup="return validateField(this)"><?php echo htmlspecialchars((string)(($_POST["address"] ?? "")), ENT_QUOTES, "UTF-8"); ?></textarea><span id="address-error" class="validation-message"><?php echo $addressError; ?></span>
                        </div>
                        <div class="form-field">
                            <label for="district">District *</label><select id="district" name="district" data-required="yes" onchange="return validateField(this)"><option value="">Choose district</option><?php foreach (districts() as $districtName) { ?><option <?php if (($_POST["district"] ?? "") == $districtName) echo "selected"; ?>><?php echo htmlspecialchars((string)$districtName, ENT_QUOTES, "UTF-8"); ?></option><?php } ?></select><span id="district-error" class="validation-message"><?php echo $districtError; ?></span>
                        </div>
                        <div class="form-field">
                            <label for="contact-number">Business Contact Number *</label><input type="tel" id="contact-number" name="contact_number" data-required="yes" value="<?php echo htmlspecialchars((string)(($_POST["contact_number"] ?? "")), ENT_QUOTES, "UTF-8"); ?>" placeholder="01XXXXXXXXX" onkeyup="return validateField(this)"><span id="contact-number-error" class="validation-message"><?php echo $contactError; ?></span>
                        </div>
                        <div class="form-field">
                            <label for="business-email">Business Email</label><input type="text" data-email="yes" id="business-email" name="business_email" value="<?php echo htmlspecialchars((string)(($_POST["business_email"] ?? "")), ENT_QUOTES, "UTF-8"); ?>" placeholder="business@example.com" onkeyup="return validateField(this)"><span id="business-email-error" class="validation-message"><?php echo $businessEmailError; ?></span>
                        </div>
                        <div class="form-field full-width">
                            <label for="description">Business Description *</label><textarea id="description" name="description" data-minlength="20" data-required="yes" rows="4" placeholder="Tell travellers about your business" onkeyup="return validateField(this)"><?php echo htmlspecialchars((string)(($_POST["description"] ?? "")), ENT_QUOTES, "UTF-8"); ?></textarea><span id="description-error" class="validation-message"><?php echo $descriptionError; ?></span>
                        </div>
                    </div>
                </fieldset>

                

                <fieldset class="form-section">
                    <legend>04 · Business Images</legend>
                    <div class="form-grid">
                        <div class="form-field">
                            <label for="business-photo">Business Logo or Photo</label><input type="file" id="business-photo" name="business_photo" accept="image/jpeg,image/png,image/webp,image/gif" onchange="return validateField(this)">
                        </div>
                        <div class="form-field">
                            <label for="additional-photo">Additional Image (optional)</label><input type="file" id="additional-photo" name="additional_photo" accept="image/jpeg,image/png,image/webp,image/gif" onchange="return validateField(this)">
                        </div>
                    </div>
                </fieldset>

                <p id="business-message" class="<?php if(empty($hasError)) echo 'success-message'; else echo 'validation-message'; ?>"><?php echo $message; ?></p>
                <div class="form-actions">
                    <input class="button" type="submit" name="submit" value="Submit Registration">
                    <input class="button" type="reset" value="Reset Form">
                </div>
            </form>

            <p class="page-links"><a href="home.php">← Homepage</a> <span>|</span> <a href="register.php">Registration Options</a> <span>|</span> <a href="login.php">Login</a></p>
        </main>

        <footer class="site-footer">
        <div class="container"><p>Explore Bangladesh · Helping local businesses connect with travellers.</p>
        </div>
        </footer>

        
        <script src="../js/image-upload.js"></script>
    <script src="../js/form-validation.js"></script>
</body>
</html>
