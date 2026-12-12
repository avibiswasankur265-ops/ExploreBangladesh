<?php

$nameError=$emailError=$phoneError=$passwordError=$confirmError=$businessNameError=$businessTypeError=$addressError=$districtError=$contactError=$businessEmailError=$descriptionError=$hasError=$message="";

$owner_name=$owner_email=$owner_phone=$password=$confirm_password=$business_name=$business_type=$address=$district=$contact_number=$business_email=$description="";

if (isset($_POST["submit"])) {

    $owner_name = trim(is_string($_POST["owner_name"] ?? null) ? $_POST["owner_name"] : "");
    $owner_email = trim(is_string($_POST["owner_email"] ?? null) ? $_POST["owner_email"] : "");
    $owner_phone = trim(is_string($_POST["owner_phone"] ?? null) ? $_POST["owner_phone"] : "");
    $password = is_string($_POST["password"] ?? null) ? $_POST["password"] : "";
    $confirm_password = is_string($_POST["confirm_password"] ?? null) ? $_POST["confirm_password"] : "";
    $business_name = trim(is_string($_POST["business_name"] ?? null) ? $_POST["business_name"] : "");
    $business_type = trim(is_string($_POST["business_type"] ?? null) ? $_POST["business_type"] : "");
    $address = trim(is_string($_POST["address"] ?? null) ? $_POST["address"] : "");
    $district = trim(is_string($_POST["district"] ?? null) ? $_POST["district"] : "");
    $contact_number = trim(is_string($_POST["contact_number"] ?? null) ? $_POST["contact_number"] : "");
    $business_email = trim(is_string($_POST["business_email"] ?? null) ? $_POST["business_email"] : "");
    $description = trim(is_string($_POST["description"] ?? null) ? $_POST["description"] : "");

    if (empty($owner_name)) {
        $nameError = "Owner name is required.";
        $hasError=1;
    } elseif (strlen($owner_name) < 3 || !preg_match("/^[A-Za-z ]+$/", $owner_name)) {
        $nameError = "Use letters and spaces only (at least 3 characters).";
        $hasError=1;
    }

    if (empty($owner_email)) {
        $emailError = "Owner email is required.";
        $hasError=1;
    } elseif (!filter_var($owner_email, FILTER_VALIDATE_EMAIL) || !preg_match("/^[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}$/", $owner_email)) {
        $emailError = "Enter a valid email address.";
        $hasError=1;
    }

    if (empty($owner_phone)) {
        $phoneError = "Phone number is required.";
        $hasError=1;
    } elseif (!preg_match("/^01[3-9][0-9]{8}$/D", $owner_phone)) {
        $phoneError = "Enter an BD 11 digit mobile number.";
        $hasError=1;
    }

    if (empty($password) && $password !== "0") {
        $passwordError = "Password is required.";
        $hasError=1;
    } elseif (strlen($password) < 8) {
        $passwordError = "Password must contain at least 8 characters.";
        $hasError=1;
    } elseif (!preg_match("/[0-9]/", $password)) {
        $passwordError = "Password must contain at least one number.";
        $hasError=1;
    }

    if (empty($confirm_password) && $confirm_password !== "0") {
        $confirmError = "Please confirm your password.";
        $hasError=1;
    } elseif (strcmp($password, $confirm_password) != 0) {
        $confirmError = "Passwords do not match.";
        $hasError=1;
    }

    if (strlen($business_name) < 3) {
        $businessNameError = "Business name must contain at least 3 characters.";
        $hasError=1;
    }

    if (empty($business_type)) {
        $businessTypeError = "Please select a business type.";
        $hasError=1;
    } elseif (!in_array($business_type, ["Hotel", "Resort", "Restaurant", "Other"], true)) {
        $businessTypeError = "Invalid business type.";
        $hasError=1;
    }

    if (strlen($address) < 8) {
        $addressError = "Address must contain at least 8 characters.";
        $hasError=1;
    }

    if (empty($district) || !preg_match("/^[A-Za-z ]+$/", $district)) {
        $districtError = "Enter a district using letters and spaces only.";
        $hasError=1;
    }

    if (empty($contact_number)) {
        $contactError = "Business contact number is required.";
        $hasError=1;
    } elseif (!preg_match("/^01[3-9][0-9]{8}$/D", $contact_number)) {
        $contactError = "Enter an 11-digit mobile number starting with 013 to 019.";
        $hasError=1;
    }

    if ($business_email !== "" && (!filter_var($business_email, FILTER_VALIDATE_EMAIL) || !preg_match("/^[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}$/", $business_email))) {
        $businessEmailError = "Enter a valid business email address.";
        $hasError=1;
    }

    if (strlen($description) < 20) {
        $descriptionError = "Description must contain at least 20 characters.";
        $hasError=1;
    }

    if (empty($hasError)) {
        $message = "Business registration information is valid. Backend submission is still required.";
    } else {
        $message = "Please correct the errors shown above.";
    }

}

?>
