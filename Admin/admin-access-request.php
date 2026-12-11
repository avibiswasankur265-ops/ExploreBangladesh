<?php
// Initialize variables and error array
$applicant_name = "";
$official_email = "";
$phone = "";
$organization = "";
$designation = "";
$employee_id = "";
$requested_role = "";
$reason = "";
$confirm_accuracy = false;

$errors = [
    'applicant_name' => '',
    'official_email' => '',
    'phone' => '',
    'organization' => '',
    'designation' => '',
    'employee_id' => '',
    'requested_role' => '',
    'supporting_document' => '',
    'reason' => '',
    'confirm_accuracy' => ''
];

$status_message = "";
$is_success = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Retrieve and sanitize text inputs using isset() and trim()
    $applicant_name = isset($_POST['applicant_name']) ? trim($_POST['applicant_name']) : '';
    $official_email = isset($_POST['official_email']) ? trim($_POST['official_email']) : '';
    $phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
    $organization = isset($_POST['organization']) ? trim($_POST['organization']) : '';
    $designation = isset($_POST['designation']) ? trim($_POST['designation']) : '';
    $employee_id = isset($_POST['employee_id']) ? trim($_POST['employee_id']) : '';
    $requested_role = isset($_POST['requested_role']) ? trim($_POST['requested_role']) : '';
    $reason = isset($_POST['reason']) ? trim($_POST['reason']) : '';
    $confirm_accuracy = isset($_POST['confirm_accuracy']);

    // Rule 1: Applicant Name Validation (empty, strlen, preg_match)
    if (empty($applicant_name)) {
        $errors['applicant_name'] = "Name is required.";
    } elseif (strlen($applicant_name) < 3 || !preg_match("/^[A-Za-z ]+$/", $applicant_name)) {
        $errors['applicant_name'] = "Enter a valid name using letters and spaces only (minimum 3 characters).";
    }

    // Rule 2: Official Email Validation (empty, filter_var)
    if (empty($official_email)) {
        $errors['official_email'] = "Official email is required.";
    } elseif (!filter_var($official_email, FILTER_VALIDATE_EMAIL)) {
        $errors['official_email'] = "Enter a valid email address.";
    }

    // Rule 3: Phone Number Validation (empty, ctype_digit, strlen, preg_match)
    if (empty($phone)) {
        $errors['phone'] = "Phone number is required.";
    } elseif (!ctype_digit($phone) || strlen($phone) !== 11 || !preg_match("/^01[3-9][0-9]{8}$/", $phone)) {
        $errors['phone'] = "Enter an 11-digit mobile number starting with 013 to 019.";
    }

    // Rule 4: Organization Validation (empty, strlen)
    if (empty($organization)) {
        $errors['organization'] = "Organization name is required.";
    } elseif (strlen($organization) < 2) {
        $errors['organization'] = "Organization name is too short.";
    }

    // Rule 5: Designation Validation (empty)
    if (empty($designation)) {
        $errors['designation'] = "Current designation is required.";
    }

    // Rule 6: Employee ID Validation (empty, ctype_alnum)
    if (empty($employee_id)) {
        $errors['employee_id'] = "Employee ID is required.";
    } elseif (!ctype_alnum(str_replace(['-', '_'], '', $employee_id))) {
        $errors['employee_id'] = "Employee ID must contain valid alphanumeric characters.";
    }

    // Rule 7: Requested Role Dropdown Validation (empty, in_array)
    $allowed_roles = ["Data Manager", "User Manager", "System Administrator"];
    if (empty($requested_role)) {
        $errors['requested_role'] = "Please select a requested role.";
    } elseif (!in_array($requested_role, $allowed_roles, true)) {
        $errors['requested_role'] = "Invalid role selected.";
    }

    // Rule 8: Supporting Document File Validation (isset, empty, mime_content_type)
    if (!isset($_FILES['supporting_document']) || $_FILES['supporting_document']['error'] === UPLOAD_ERR_NO_FILE || empty($_FILES['supporting_document']['name'])) {
        $errors['supporting_document'] = "Please attach a supporting document.";
    } elseif ($_FILES['supporting_document']['error'] !== UPLOAD_ERR_OK) {
        $errors['supporting_document'] = "Error uploading supporting document.";
    } else {
        $allowed_mimes = ['application/pdf', 'image/jpeg', 'image/png', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];
        $detected_mime = mime_content_type($_FILES['supporting_document']['tmp_name']);
        if (!in_array($detected_mime, $allowed_mimes, true)) {
            $errors['supporting_document'] = "Only PDF, DOC, DOCX, JPG, or PNG files are allowed.";
        }
    }

    // Rule 9: Reason for Request Validation (empty, strlen)
    if (empty($reason)) {
        $errors['reason'] = "Reason for request is required.";
    } elseif (strlen($reason) < 20) {
        $errors['reason'] = "Please write at least 20 characters.";
    }

    // Rule 10: Confirmation Checkbox Validation
    if (!$confirm_accuracy) {
        $errors['confirm_accuracy'] = "Please confirm that the information is accurate.";
    }

    // Check if there are any validation errors
    $has_errors = false;
    foreach ($errors as $err) {
        if (!empty($err)) {
            $has_errors = true;
            break;
        }
    }

    if (!$has_errors) {
        $is_success = true;
        $status_message = "Admin access request submitted and validated successfully on the server!";
        // Clear form values after successful submission
        $applicant_name = $official_email = $phone = $organization = $designation = $employee_id = $requested_role = $reason = "";
        $confirm_accuracy = false;
    } else {
        $status_message = "Please correct the server-side validation errors shown above.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Explore Bangladesh | Admin Access Request</title>
    <link rel="stylesheet" href="ankstyle.css">
    <link rel="stylesheet" href="admin.css">
</head>
<body>

    <header class="site-header">
        <div class="container">
            <h1 id="main-heading">Explore Bangladesh</h1>
            <p class="tagline">Admin Access Request</p>
        </div>
    </header>

    <main class="container form-page">
        <h2>Admin Access Request</h2>

        <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post" enctype="multipart/form-data" id="admin-form" novalidate>
            <fieldset class="form-section">
                <legend>Applicant Information</legend>
                <div class="form-grid">
                    <div class="form-field">
                        <label for="applicant-name">Name:</label>
                        <input type="text" id="applicant-name" name="applicant_name" value="<?php echo htmlspecialchars($applicant_name); ?>" onkeyup="checkApplicantName()">
                        <p id="applicant-name-error" class="validation-message"><?php echo htmlspecialchars($errors['applicant_name']); ?></p>
                    </div>

                    <div class="form-field">
                        <label for="official-email">Official Email:</label>
                        <input type="email" id="official-email" name="official_email" value="<?php echo htmlspecialchars($official_email); ?>" onkeyup="checkOfficialEmail()">
                        <p id="official-email-error" class="validation-message"><?php echo htmlspecialchars($errors['official_email']); ?></p>
                    </div>

                    <div class="form-field">
                        <label for="phone">Phone:</label>
                        <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($phone); ?>" onkeyup="checkAdminPhone()">
                        <p id="phone-error" class="validation-message"><?php echo htmlspecialchars($errors['phone']); ?></p>
                    </div>

                    <div class="form-field">
                        <label for="organization">Organization:</label>
                        <input type="text" id="organization" name="organization" value="<?php echo htmlspecialchars($organization); ?>" onkeyup="checkOrganization()">
                        <p id="organization-error" class="validation-message"><?php echo htmlspecialchars($errors['organization']); ?></p>
                    </div>

                    <div class="form-field">
                        <label for="designation">Current Designation:</label>
                        <input type="text" id="designation" name="designation" value="<?php echo htmlspecialchars($designation); ?>" onkeyup="checkDesignation()">
                        <p id="designation-error" class="validation-message"><?php echo htmlspecialchars($errors['designation']); ?></p>
                    </div>

                    <div class="form-field">
                        <label for="employee-id">Employee ID:</label>
                        <input type="text" id="employee-id" name="employee_id" value="<?php echo htmlspecialchars($employee_id); ?>" onkeyup="checkEmployeeId()">
                        <p id="employee-id-error" class="validation-message"><?php echo htmlspecialchars($errors['employee_id']); ?></p>
                    </div>
                </div>
            </fieldset>

            <fieldset class="form-section">
                <legend>Access Request</legend>
                <div class="form-grid">
                    <div class="form-field">
                        <label for="requested-role">Requested Role:</label>
                        <select id="requested-role" name="requested_role" onchange="checkRequestedRole()">
                            <option value="">Select</option>
                            <option value="Data Manager" <?php echo ($requested_role === "Data Manager") ? "selected" : ""; ?>>Data Manager</option>
                            <option value="User Manager" <?php echo ($requested_role === "User Manager") ? "selected" : ""; ?>>User Manager</option>
                            <option value="System Administrator" <?php echo ($requested_role === "System Administrator") ? "selected" : ""; ?>>System Administrator</option>
                        </select>
                        <p id="requested-role-error" class="validation-message"><?php echo htmlspecialchars($errors['requested_role']); ?></p>
                    </div>

                    <div class="form-field">
                        <label for="supporting-document">Supporting Document:</label>
                        <input type="file" id="supporting-document" name="supporting_document" onchange="checkSupportingDocument()">
                        <p id="supporting-document-error" class="validation-message"><?php echo htmlspecialchars($errors['supporting_document']); ?></p>
                    </div>

                    <div class="form-field full-width">
                        <label for="reason">Reason for Request:</label>
                        <textarea id="reason" name="reason" rows="4" onkeyup="checkReason()"><?php echo htmlspecialchars($reason); ?></textarea>
                        <p id="reason-error" class="validation-message"><?php echo htmlspecialchars($errors['reason']); ?></p>
                    </div>
                </div>
            </fieldset>

            <fieldset class="form-section">
                <legend>Confirmation</legend>
                <div class="form-field">
                    <p>
                        <input type="checkbox" id="confirm-accuracy" name="confirm_accuracy" <?php echo $confirm_accuracy ? "checked" : ""; ?> onchange="checkConfirmation()">
                        <label for="confirm-accuracy">I confirm that the information provided is accurate.</label>
                    </p>
                    <p id="confirm-accuracy-error" class="validation-message"><?php echo htmlspecialchars($errors['confirm_accuracy']); ?></p>
                </div>
            </fieldset>

            <p id="admin-message" class="<?php echo $is_success ? 'success-message' : 'validation-message'; ?>"><?php echo htmlspecialchars($status_message); ?></p>

            <div class="form-actions">
                <input class="button" type="submit" value="Submit">
                <input class="button reset-button" type="reset" value="Reset">
            </div>
        </form>

        <div class="page-links">
            <a href="../Login/login.php">Login</a> |
            <a href="../Register/register.php">Registration Options</a> |
            <a href="../Homepage/View/homepage.html">Homepage</a>
        </div>
    </main>

    <script src="admin.js"></script>
</body>
</html>
