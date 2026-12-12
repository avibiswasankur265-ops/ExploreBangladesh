<?php
$guideErrors = [];
$guideMessage = "";
if (isset($_POST["submit"])) {
    $full_name = trim(is_string($_POST["full_name"] ?? null) ? $_POST["full_name"] : "");
    $email = trim(is_string($_POST["email"] ?? null) ? $_POST["email"] : "");
    $phone = trim(is_string($_POST["phone"] ?? null) ? $_POST["phone"] : "");
    $district = trim(is_string($_POST["district"] ?? null) ? $_POST["district"] : "");
    $address = trim(is_string($_POST["address"] ?? null) ? $_POST["address"] : "");
    $password = is_string($_POST["password"] ?? null) ? $_POST["password"] : "";
    $confirm_password = is_string($_POST["confirm_password"] ?? null) ? $_POST["confirm_password"] : "";
    $experience = trim(is_string($_POST["experience"] ?? null) ? $_POST["experience"] : "");
    $languages = trim(is_string($_POST["languages"] ?? null) ? $_POST["languages"] : "");
    $specialization = trim(is_string($_POST["specialization"] ?? null) ? $_POST["specialization"] : "");
    $destinations = trim(is_string($_POST["destinations"] ?? null) ? $_POST["destinations"] : "");
    $cost = trim(is_string($_POST["cost"] ?? null) ? $_POST["cost"] : "");
    $duration = trim(is_string($_POST["duration"] ?? null) ? $_POST["duration"] : "");
    $tourists = trim(is_string($_POST["tourists"] ?? null) ? $_POST["tourists"] : "");
    $bio = trim(is_string($_POST["bio"] ?? null) ? $_POST["bio"] : "");

    if (empty($full_name)) $guideErrors[] = "Full name is required.";
    elseif (strlen($full_name) < 3 || !preg_match("/^[A-Za-z ]+$/", $full_name)) $guideErrors[] = "Enter a valid name using letters and spaces only.";
    if (empty($email)) $guideErrors[] = "Email is required.";
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $guideErrors[] = "Enter a valid email address.";
    if (empty($phone)) $guideErrors[] = "Phone number is required.";
    elseif (!preg_match("/^01[3-9][0-9]{8}$/D", $phone)) $guideErrors[] = "Enter a valid 11-digit Bangladesh mobile number.";
    if (empty($district) || !preg_match("/^[A-Za-z ]+$/", $district)) $guideErrors[] = "Enter a valid current district.";
    if (empty($address) || strlen($address) < 8) $guideErrors[] = "Full address must contain at least 8 characters.";
    if (empty($password) && $password !== "0") $guideErrors[] = "Password is required.";
    elseif (strlen($password) < 8 || !preg_match("/[0-9]/", $password)) $guideErrors[] = "Password must be at least 8 characters and contain a number.";
    if (empty($confirm_password) && $confirm_password !== "0") $guideErrors[] = "Please confirm your password.";
    elseif (strcmp($password, $confirm_password) !== 0) $guideErrors[] = "Passwords do not match.";
    if ($experience === "" || !is_numeric($experience) || (int)$experience < 0) $guideErrors[] = "Enter valid years of experience.";
    if (empty($languages)) $guideErrors[] = "Languages spoken is required.";
    if (empty($specialization)) $guideErrors[] = "Please select a specialization.";
    if (empty($destinations)) $guideErrors[] = "Districts or destinations covered is required.";
    if ($cost === "" || !is_numeric($cost) || (float)$cost < 0) $guideErrors[] = "Enter a valid guiding cost.";
    if (empty($duration)) $guideErrors[] = "Tour duration is required.";
    if ($tourists === "" || !is_numeric($tourists) || (int)$tourists < 1) $guideErrors[] = "Maximum number of tourists must be at least 1.";
    if (empty($bio) || strlen($bio) < 20) $guideErrors[] = "Biography must contain at least 20 characters.";
    if (!isset($_FILES["photo"]) || $_FILES["photo"]["error"] !== UPLOAD_ERR_OK) $guideErrors[] = "Profile photo is required.";
    if (isset($_FILES["identity"]) && $_FILES["identity"]["error"] !== UPLOAD_ERR_NO_FILE && $_FILES["identity"]["error"] !== UPLOAD_ERR_OK) $guideErrors[] = "Identity document upload failed.";

    if (!$guideErrors) $guideMessage = "Tour Guide registration information is valid. Backend/database submission is still required.";
    else $guideMessage = "Please correct the errors shown below.";
}
?>