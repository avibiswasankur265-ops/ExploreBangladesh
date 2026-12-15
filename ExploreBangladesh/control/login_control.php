<?php

$emailError=$passwordError=$typeError=$hasError=$message="";

$email=$password=$account_type="";

if (isset($_POST["submit"])) {

    $email = trim(is_string($_POST["email"] ?? null) ? $_POST["email"] : "");
    $password = is_string($_POST["password"] ?? null) ? $_POST["password"] : "";
    $account_type = trim(is_string($_POST["account_type"] ?? null) ? $_POST["account_type"] : "");

    if (empty($email)) {
        $emailError = "Email is required.";
        $hasError=1;
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || !preg_match("/^[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}$/", $email)) {
        $emailError = "Enter a valid email address.";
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

    if (empty($account_type)) {
        $typeError = "Please select an account type.";
        $hasError=1;
    } elseif (!in_array($account_type, ["Traveler", "Tour Guide", "Hotel & Restaurant Owner", "Administrator"], true)) {
        $typeError = "Invalid account type.";
        $hasError=1;
    }

    if (empty($hasError)) {
        $message = "All fields are valid.";
    } else {
        $message = "Please correct the errors shown above.";
    }

}

?>
