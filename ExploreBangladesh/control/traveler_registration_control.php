<?php
$travelerErrors = [];
$travelerMessage = "";
if (isset($_POST["submit"])) {
    $full_name = trim(is_string($_POST["full_name"] ?? null) ? $_POST["full_name"] : "");
    $email = trim(is_string($_POST["email"] ?? null) ? $_POST["email"] : "");
    $phone = trim(is_string($_POST["phone"] ?? null) ? $_POST["phone"] : "");
    $birth_date = trim(is_string($_POST["birth_date"] ?? null) ? $_POST["birth_date"] : "");
    $password = is_string($_POST["password"] ?? null) ? $_POST["password"] : "";
    $confirm_password = is_string($_POST["confirm_password"] ?? null) ? $_POST["confirm_password"] : "";
    $home_district = trim(is_string($_POST["home_district"] ?? null) ? $_POST["home_district"] : "");

    if (empty($full_name)) $travelerErrors[] = "Full name is required.";
    elseif (strlen($full_name) < 3 || !preg_match("/^[A-Za-z ]+$/", $full_name)) $travelerErrors[] = "Enter a valid name using letters and spaces only (at least 3 characters).";
    if (empty($email)) $travelerErrors[] = "Email is required.";
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $travelerErrors[] = "Enter a valid email address.";
    if (empty($phone)) $travelerErrors[] = "Phone number is required.";
    elseif (!preg_match("/^01[3-9][0-9]{8}$/D", $phone)) $travelerErrors[] = "Enter a valid 11-digit Bangladesh mobile number.";
    if (empty($birth_date)) $travelerErrors[] = "Date of birth is required.";
    if (empty($password) && $password !== "0") $travelerErrors[] = "Password is required.";
    elseif (strlen($password) < 8 || !preg_match("/[0-9]/", $password)) $travelerErrors[] = "Password must be at least 8 characters and contain a number.";
    if (empty($confirm_password) && $confirm_password !== "0") $travelerErrors[] = "Please confirm your password.";
    elseif (strcmp($password, $confirm_password) !== 0) $travelerErrors[] = "Passwords do not match.";
    if (empty($home_district)) $travelerErrors[] = "Home district is required.";
    elseif (!preg_match("/^[A-Za-z ]+$/", $home_district)) $travelerErrors[] = "Home district must contain letters and spaces only.";

    if (!$travelerErrors) $travelerMessage = "Traveler registration information is valid. Backend/database submission is still required.";
    else $travelerMessage = "Please correct the errors shown below.";
}
?>