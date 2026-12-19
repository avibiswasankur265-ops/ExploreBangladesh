<?php include "../control/login_control.php"; ?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Explore Bangladesh | Login</title>
        <link rel="stylesheet" href="../css/style_login&amp;buisness.css">
        <link rel="stylesheet" href="../css/forms.css">
    </head>
    <body class="login-page">
        <table class="page-shell login-shell" cellpadding="10" cellspacing="0">
            <tr><td align="center">
                <p class="brand-mark">EXPLORE <span>BANGLADESH</span></p>
                <h1 class="page-title">Welcome Back</h1>
                <p class="subtitle">Sign in to continue your journey.</p>

                <hr>
                </td>
            </tr>
            <tr><td>
                <form  class="auth-form" id="login-form" action="" method="post" novalidate onsubmit="return validateForm(this)">
                    <input type="hidden" name="csrf" value="<?php echo htmlspecialchars((string)$_SESSION["csrf"], ENT_QUOTES, "UTF-8"); ?>">
                    <fieldset>
                        <legend>Account Details</legend>
                        <table class="form-table" cellpadding="8" cellspacing="0">
                            <tr><td class="label-cell">
                                <label for="email">Email Address:</label></td><td><input type="text" data-email="yes" id="email" name="email" data-required="yes" value="<?php echo htmlspecialchars((string)$email, ENT_QUOTES, "UTF-8"); ?>" onkeyup="return validateField(this)"><span id="login-email-error" class="validation-message"><?php echo $emailError; ?></span></td>
                            </tr>
                            <tr><td>
                                <label for="password">Password:</label></td><td><input type="password" id="password" name="password" data-required="yes" onkeyup="return validateField(this)"> <span id="login-password-error" class="validation-message"><?php echo $passwordError; ?></span></td>
                            </tr>
                            <tr><td>
                                <label for="account-type">Account Type:</label></td><td>
                                <select id="account-type" name="account_type" data-required="yes" onchange="return validateField(this)">
                                <option value="">Select account type</option>
                                <option<?php if ($account_type == "Traveler") echo " selected"; ?>>Traveler</option><option<?php if ($account_type == "Tour Guide") echo " selected"; ?>>Tour Guide</option><option<?php if ($account_type == "Hotel & Restaurant Owner") echo " selected"; ?>>Hotel &amp; Restaurant Owner</option><option<?php if ($account_type == "Administrator") echo " selected"; ?>>Administrator</option>
                                </select><span id="login-type-error" class="validation-message"><?php echo $typeError; ?></span>
                                </td>
                            </tr>
                            <tr><td></td><td><input type="checkbox" id="remember" name="remember" <?php if (isset($_COOKIE["remember_email"])) echo "checked"; ?> onchange="return validateField(this)"> <label for="remember">Remember me</label></td>
                            </tr>
                            <tr><td colspan="2"><p id="login-message" class="<?php if(empty($hasError)) echo 'success-message'; else echo 'validation-message'; ?>"><?php echo $message; ?></p></td>
                            </tr>
                            <tr><td colspan="2" align="center"><input type="submit" name="login" value="Login"> <input type="reset" value="Reset"></td>
                            </tr>
                        </table>
                    </fieldset>
                </form>
                </td>
            </tr>
            <tr><td align="center">
                <p class="bottom-links"><a href="home.php">Homepage</a><span>•</span><a href="register.php">Create an Account</a></p>
                </td>
            </tr>
        </table>
        
        <script src="../js/form-validation.js"></script>
</body>
</html>
