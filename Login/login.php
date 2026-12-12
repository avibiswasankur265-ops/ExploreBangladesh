<?php include "../control/login_control.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Explore Bangladesh | Login</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body class="login-page">
    <table class="page-shell login-shell" cellpadding="10" cellspacing="0">
        <tr><td align="center">
            <p class="brand-mark">EXPLORE <span>BANGLADESH</span></p>
            <h1 class="page-title">Welcome Back</h1>
            <p class="subtitle">Sign in to continue your journey.</p>
            
            <hr>
        </td></tr>
        <tr><td>
            <form novalidate class="auth-form" id="login-form" action="" method="post">
                <fieldset>
                    <legend>Account Details</legend>
                    <table class="form-table" cellpadding="8" cellspacing="0">
                        <tr><td class="label-cell"><label for="email">Email Address:</label></td><td><input type="email" id="email" name="email"><p id="login-email-error" class="validation-message"><?php echo $emailError; ?></p></td></tr>
                        <tr><td><label for="password">Password:</label></td><td><input type="password" id="password" name="password"> <p id="login-password-error" class="validation-message"><?php echo $passwordError; ?></p></td></tr>
                        <tr><td><label for="account-type">Account Type:</label></td><td>
                            <select id="account-type" name="account_type">
                                <option value="">Select account type</option>
                                <option>Traveler</option><option>Tour Guide</option><option>Hotel &amp; Restaurant Owner</option><option>Administrator</option>
                            </select><p id="login-type-error" class="validation-message"><?php echo $typeError; ?></p>
                        </td></tr>
                        <tr><td></td><td><input type="checkbox" id="remember" name="remember"> <label for="remember">Remember me</label></td></tr>
                        <tr><td colspan="2"><p id="login-message" class="<?php if(empty($hasError)) echo 'success-message'; else echo 'validation-message'; ?>"><?php echo $message; ?></p></td></tr>
                        <tr><td colspan="2" align="center"><input type="submit" name="submit" value="Login"> <input type="reset" value="Reset"></td></tr>
                    </table>
                </fieldset>
            </form>
        </td></tr>
        <tr><td align="center">
            <p class="bottom-links"><a href="../Homepage/View/homepage.php">Homepage</a><span>•</span><a href="../Register/register.php">Create an Account</a></p>
        </td></tr>
    </table>
</body>
</html>
