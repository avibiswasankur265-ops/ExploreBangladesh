<?php
$adminErrors = [];
$adminMessage = "";
if (isset($_POST["submit"])) {
    $applicant = trim(is_string($_POST["applicant_name"] ?? null) ? $_POST["applicant_name"] : "");
    $email = trim(is_string($_POST["official_email"] ?? null) ? $_POST["official_email"] : "");
    $phone = trim(is_string($_POST["phone"] ?? null) ? $_POST["phone"] : "");
    $organization = trim(is_string($_POST["organization"] ?? null) ? $_POST["organization"] : "");
    $designation = trim(is_string($_POST["designation"] ?? null) ? $_POST["designation"] : "");
    $employeeId = trim(is_string($_POST["employee_id"] ?? null) ? $_POST["employee_id"] : "");
    $role = trim(is_string($_POST["requested_role"] ?? null) ? $_POST["requested_role"] : "");
    $reason = trim(is_string($_POST["reason"] ?? null) ? $_POST["reason"] : "");

    // Five predefined PHP functions not used in the original project's PHP controls:
    // ctype_alpha(), ctype_digit(), ctype_alnum(), str_word_count(), str_ends_with().
    if (empty($applicant)) $adminErrors[] = "Name is required.";
    elseif (strlen($applicant) < 3 || !ctype_alpha(str_replace(" ", "", $applicant))) $adminErrors[] = "Enter a valid name using letters and spaces only.";
    if (empty($email)) $adminErrors[] = "Official email is required.";
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $adminErrors[] = "Enter a valid email address.";
    if (empty($phone)) $adminErrors[] = "Phone number is required.";
    elseif (strlen($phone) !== 11 || substr($phone, 0, 2) !== "01" || !ctype_digit(substr($phone, 2)) || !preg_match("/^01[3-9][0-9]{8}$/D", $phone)) $adminErrors[] = "Enter an 11-digit mobile number starting with 013 to 019.";
    if (empty($organization)) $adminErrors[] = "Organization name is required.";
    elseif (strlen($organization) < 2) $adminErrors[] = "Organization name is too short.";
    if (empty($designation)) $adminErrors[] = "Current designation is required.";
    if (empty($employeeId)) $adminErrors[] = "Employee ID is required.";
    elseif (!ctype_alnum(str_replace(array("-", "_"), "", $employeeId))) $adminErrors[] = "Employee ID may contain letters, numbers, hyphens, and underscores only.";
    if (empty($role)) $adminErrors[] = "Please select a requested role.";
    elseif (!in_array($role, array("Data Manager", "User Manager", "System Administrator"), true)) $adminErrors[] = "Invalid requested role.";
    if (empty($reason)) $adminErrors[] = "Reason for request is required.";
    elseif (strlen($reason) < 20 || str_word_count($reason) < 1) $adminErrors[] = "Please write a reason with at least 20 characters.";

    if (!isset($_FILES["supporting_document"]) || $_FILES["supporting_document"]["error"] !== UPLOAD_ERR_OK) {
        $adminErrors[] = "Please attach a supporting document.";
    } else {
        $fileName = strtolower($_FILES["supporting_document"]["name"] ?? "");
        if (!(str_ends_with($fileName, ".pdf") || str_ends_with($fileName, ".doc") || str_ends_with($fileName, ".docx"))) $adminErrors[] = "Supporting document must be a PDF, DOC, or DOCX file.";
    }
    if (!isset($_POST["confirm_accuracy"])) $adminErrors[] = "Please confirm that the information provided is accurate.";

    if (!$adminErrors) $adminMessage = "Admin access request information is valid. Backend/database submission is still required.";
    else $adminMessage = "Please correct the errors shown below.";
}
?>