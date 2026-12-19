<?php include "../control/tourguide/registration_tourguide_control.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tour Guide Registration</title>
    <link rel="stylesheet" href="../css/style_login&amp;buisness.css">
    <link rel="stylesheet" href="../css/forms.css">
    <link rel="stylesheet" href="../css/guide-register.css">
</head>
<body class="tourguide-register">
<header class="site-header compact-header"><div class="container"><h1>Tour Guide Registration</h1><p>Tell us about your guiding experience and start managing tours.</p></div></header>
<main class="container">
    <form class="auth-form" method="post" action="" novalidate onsubmit="return validateForm(this)" onreset="return resetRegistration(this)">
        <input type="hidden" name="csrf" value="<?php echo htmlspecialchars($_SESSION["csrf"]); ?>">
        <?php if (!empty($message)) { ?><p class="validation-message"><?php echo htmlspecialchars($message); ?></p><?php } ?>
        <label>Full name<br><input name="full_name" id="full-name" type="text" data-required="yes" data-maxlength="120" value="<?php echo htmlspecialchars($_POST["full_name"] ?? ""); ?>" onkeyup="return validateField(this)"><span class="validation-message"><?php echo $nameError; ?></span></label>
        <label>Email<br><input name="email" id="email" type="text" data-email="yes" data-required="yes" data-maxlength="190" value="<?php echo htmlspecialchars($_POST["email"] ?? ""); ?>" onkeyup="return validateField(this)"><span class="validation-message"><?php echo $emailError; ?></span></label>
        <label>Phone<br><input name="phone" id="phone" type="tel" data-required="yes" value="<?php echo htmlspecialchars($_POST["phone"] ?? ""); ?>" onkeyup="return validateField(this)"><span class="validation-message"><?php echo $phoneError; ?></span></label>
        <label>Guiding district<br><select name="district" data-required="yes" onchange="return validateField(this)"><option value="">Choose district</option><?php foreach (districts() as $districtName) { ?><option <?php if (($_POST["district"] ?? "") == $districtName) echo "selected"; ?>><?php echo htmlspecialchars($districtName); ?></option><?php } ?></select><span class="validation-message"><?php echo $districtError; ?></span></label>
        <label>Guiding experience (years)<br>
            <input name="experience" type="text" data-required="yes" data-pattern="[0-9]+" data-number="yes" data-min="0" data-max="60" value="<?php echo htmlspecialchars($_POST["experience"] ?? "0"); ?>" onkeyup="return validateField(this)"><span class="validation-message"><?php echo $experienceError; ?></span>
        </label>
        <label>Languages you speak<br>
            <input name="languages" type="text" placeholder="e.g. Bangla, English" data-required="yes" data-maxlength="200" value="<?php echo htmlspecialchars($_POST["languages"] ?? ""); ?>" onkeyup="return validateField(this)"><span class="validation-message"><?php echo $languagesError; ?></span>
        </label>
        <label>Gender (optional)<br>
            <select name="gender" onchange="return validateField(this)">
                <option value="">Choose gender</option>
                <?php foreach ($genders as $genderName) { ?>
                    <option <?php if (($_POST["gender"] ?? "") == $genderName) echo "selected"; ?>><?php echo htmlspecialchars($genderName); ?></option>
                <?php } ?>
            </select><span class="validation-message"><?php echo $genderError; ?></span>
        </label>
        <label>Tour specialization (optional)<br>
            <select name="specialization" onchange="return validateField(this)">
                <option value="">Choose specialization</option>
                <?php foreach ($specializations as $type) { ?>
                    <option <?php if (($_POST["specialization"] ?? "") == $type) echo "selected"; ?>><?php echo htmlspecialchars($type); ?></option>
                <?php } ?>
            </select><span class="validation-message"><?php echo $specializationError; ?></span>
        </label>
        <label class="full-field">Guide biography (optional)<br>
            <textarea name="introduction" rows="4" data-maxlength="1000" placeholder="Tell travelers about your guiding background" onkeyup="return validateField(this)"><?php echo htmlspecialchars($_POST["introduction"] ?? ""); ?></textarea><span class="validation-message"><?php echo $introductionError; ?></span>
        </label>
        <label>Password<br><input name="password" type="password" data-required="yes" onkeyup="return validateField(this)"><span class="validation-message"><?php echo $passwordError; ?></span></label>
        <label>Confirm password<br><input name="confirm_password" type="password" data-required="yes" onkeyup="return validateField(this)"><span class="validation-message"><?php echo $confirmError; ?></span></label>
        <p class="register-action"><input class="button" type="submit" name="submit" value="Register as Tour Guide"> <input type="reset" value="Reset"></p>
    </form>
    <p class="register-links"><a href="login.php">Login</a> | <a href="register.php">Back</a> | <a href="home.php">Homepage</a></p>
</main>
    <script src="../js/form-validation.js"></script>
</body>
</html>
