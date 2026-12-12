<?php include "../control/admin_registration_control.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Explore Bangladesh | Admin Access Request</title>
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

        <form action="" method="post" id="admin-form" enctype="multipart/form-data" novalidate>
            <fieldset class="form-section">
                <legend>Applicant Information</legend>
                <div class="form-grid">
                    <div class="form-field">
                        <label for="applicant-name">Name:</label>
                        <input type="text" id="applicant-name" name="applicant_name" onkeyup="checkApplicantName()">
                        <p id="applicant-name-error" class="validation-message"></p>
                    </div>

                    <div class="form-field">
                        <label for="official-email">Official Email:</label>
                        <input type="email" id="official-email" name="official_email" onkeyup="checkOfficialEmail()">
                        <p id="official-email-error" class="validation-message"></p>
                    </div>

                    <div class="form-field">
                        <label for="phone">Phone:</label>
                        <input type="tel" id="phone" name="phone" onkeyup="checkAdminPhone()">
                        <p id="phone-error" class="validation-message"></p>
                    </div>

                    <div class="form-field">
                        <label for="organization">Organization:</label>
                        <input type="text" id="organization" name="organization" onkeyup="checkOrganization()">
                        <p id="organization-error" class="validation-message"></p>
                    </div>

                    <div class="form-field">
                        <label for="designation">Current Designation:</label>
                        <input type="text" id="designation" name="designation" onkeyup="checkDesignation()">
                        <p id="designation-error" class="validation-message"></p>
                    </div>

                    <div class="form-field">
                        <label for="employee-id">Employee ID:</label>
                        <input type="text" id="employee-id" name="employee_id" onkeyup="checkEmployeeId()">
                        <p id="employee-id-error" class="validation-message"></p>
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
                            <option value="Data Manager">Data Manager</option>
                            <option value="User Manager">User Manager</option>
                            <option value="System Administrator">System Administrator</option>
                        </select>
                        <p id="requested-role-error" class="validation-message"></p>
                    </div>

                    <div class="form-field">
                        <label for="supporting-document">Supporting Document:</label>
                        <input type="file" id="supporting-document" name="supporting_document" onchange="checkSupportingDocument()">
                        <p id="supporting-document-error" class="validation-message"></p>
                    </div>

                    <div class="form-field full-width">
                        <label for="reason">Reason for Request:</label>
                        <textarea id="reason" name="reason" rows="4" onkeyup="checkReason()"></textarea>
                        <p id="reason-error" class="validation-message"></p>
                    </div>
                </div>
            </fieldset>

            <fieldset class="form-section">
                <legend>Confirmation</legend>
                <div class="form-field">
                    <p>
                        <input type="checkbox" id="confirm-accuracy" name="confirm_accuracy" onchange="checkConfirmation()">
                        <label for="confirm-accuracy">I confirm that the information provided is accurate.</label>
                    </p>
                    <p id="confirm-accuracy-error" class="validation-message"></p>
                </div>
            </fieldset>

            <div id="admin-message" class="validation-message"><?php echo htmlspecialchars($adminMessage); ?><br><?php foreach ($adminErrors as $error) { echo htmlspecialchars($error) . "<br>"; } ?></div>

            <div class="form-actions">
                <input class="button" type="submit" name="submit" value="Submit">
                <input class="button reset-button" type="reset" value="Reset">
            </div>
        </form>

        <div class="page-links">
            <a href="../Login/login.php">Login</a> |
            <a href="../Register/register.php">Registration Options</a> |
            <a href="../Homepage/View/homepage.php">Homepage</a>
        </div>
    </main>

    <script src="admin.js"></script>
</body>
</html>
