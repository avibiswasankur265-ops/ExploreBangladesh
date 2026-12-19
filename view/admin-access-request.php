<?php include "../control/admin/admin_access_control.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Explore Bangladesh | Admin Access Request</title>
    <link rel="stylesheet" href="../css/style_login&amp;buisness.css">
    <link rel="stylesheet" href="../css/forms.css">
    <link rel="stylesheet" href="../css/admin-register.css">
</head>
<body class="admin-register">
    <header class="site-header"><div class="container">
        <h1>Administrator Access Request</h1>
        <p>Submit your details for approval by an existing administrator.</p>
    </div></header>
    <main class="container">
        <form action="" method="post" id="admin-form" novalidate onsubmit="return validateForm(this)" onreset="return resetRegistration(this)">
            <input type="hidden" name="csrf" value="<?php echo htmlspecialchars($_SESSION["csrf"]); ?>">
            <fieldset>
                <legend>Applicant Information</legend>
                <div class="admin-fields">
                    <label for="applicant-name">Name
                        <input type="text" id="applicant-name" name="applicant_name" data-required="yes" data-maxlength="120" onkeyup="return validateField(this)" value="<?php echo htmlspecialchars($_POST["applicant_name"] ?? ""); ?>"><span class="validation-message"><?php echo $nameError; ?></span>
                    </label>
                    <label for="official-email">Official Email
                        <input type="text" id="official-email" name="official_email" data-required="yes" data-email="yes" data-maxlength="190" onkeyup="return validateField(this)" value="<?php echo htmlspecialchars($_POST["official_email"] ?? ""); ?>"><span class="validation-message"><?php echo $emailError; ?></span>
                    </label>
                    <label for="phone">Phone
                        <input type="tel" id="phone" name="phone" data-required="yes" onkeyup="return validateField(this)" value="<?php echo htmlspecialchars($_POST["phone"] ?? ""); ?>"><span class="validation-message"><?php echo $phoneError; ?></span>
                    </label>
                    <label for="organization">Organization
                        <input type="text" id="organization" name="organization" data-required="yes" data-maxlength="150" onkeyup="return validateField(this)" value="<?php echo htmlspecialchars($_POST["organization"] ?? ""); ?>"><span class="validation-message"><?php echo $organizationError; ?></span>
                    </label>
                    <label for="designation">Current Designation
                        <input type="text" id="designation" name="designation" data-required="yes" data-maxlength="150" onkeyup="return validateField(this)" value="<?php echo htmlspecialchars($_POST["designation"] ?? ""); ?>"><span class="validation-message"><?php echo $designationError; ?></span>
                    </label>
                    <label for="employee-id">Employee ID
                        <input type="text" id="employee-id" name="employee_id" data-required="yes" data-maxlength="100" onkeyup="return validateField(this)" value="<?php echo htmlspecialchars($_POST["employee_id"] ?? ""); ?>"><span class="validation-message"><?php echo $employeeError; ?></span>
                    </label>
                </div>
            </fieldset>
            <fieldset>
                <legend>Access Request</legend>
                <label for="requested-role">Requested Role
                    <select id="requested-role" name="requested_role" data-required="yes" onchange="return validateField(this)">
                        <option value="">Select role</option>
                        <?php foreach (array("Data Manager", "User Manager", "System Administrator") as $role) { ?>
                            <option <?php if (($_POST["requested_role"] ?? "") == $role) echo "selected"; ?>><?php echo htmlspecialchars($role); ?></option>
                        <?php } ?>
                    </select><span class="validation-message"><?php echo $roleError; ?></span>
                </label>
                <label for="specialization">Area of expertise (optional)
                    <input type="text" id="specialization" name="specialization" placeholder="e.g. Data management, user support" data-maxlength="200" onkeyup="return validateField(this)" value="<?php echo htmlspecialchars($_POST["specialization"] ?? ""); ?>"><span class="validation-message"><?php echo $specializationError; ?></span>
                </label>
                <label for="introduction">Professional background (optional)
                    <textarea id="introduction" name="introduction" rows="4" data-maxlength="1000" onkeyup="return validateField(this)"><?php echo htmlspecialchars($_POST["introduction"] ?? ""); ?></textarea><span class="validation-message"><?php echo $introductionError; ?></span>
                </label>
                <label for="reason">Reason for Request
                    <textarea id="reason" name="reason" data-required="yes" data-maxlength="2000" rows="4" onkeyup="return validateField(this)"><?php echo htmlspecialchars($_POST["reason"] ?? ""); ?></textarea><span class="validation-message"><?php echo $reasonError; ?></span>
                </label>
            </fieldset>
            <fieldset>
                <legend>Confirmation</legend>
                <div class="admin-fields">
                    <label>Password
                        <input type="password" name="password" data-required="yes" onkeyup="return validateField(this)"><span class="validation-message"><?php echo $passwordError; ?></span>
                    </label>
                    <label>Confirm password
                        <input type="password" name="confirm_password" data-required="yes" onkeyup="return validateField(this)"><span class="validation-message"><?php echo $confirmError; ?></span>
                    </label>
                </div>
                <label class="confirm-label"><input type="checkbox" id="confirm-accuracy" name="confirm_accuracy" data-required="yes" onchange="return validateField(this)"> I confirm that the information provided is accurate.<span class="validation-message"><?php echo $accuracyError; ?></span></label>
            </fieldset>
            <?php if (!empty($message)) { ?><p id="admin-message"><?php echo htmlspecialchars($message); ?></p><?php } ?>
            <p class="admin-actions"><input class="button" type="submit" name="submit" value="Submit Request"> <input type="reset" value="Reset"></p>
        </form>
        <p class="register-links"><a href="login.php">Login</a> | <a href="register.php">Registration Options</a> | <a href="home.php">Homepage</a></p>
    </main>
    <script src="../js/form-validation.js"></script>
</body>
</html>
