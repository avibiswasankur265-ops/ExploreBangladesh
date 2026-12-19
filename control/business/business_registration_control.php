<?php

if (basename($_SERVER["SCRIPT_NAME"]) == "business_registration_control.php") {
    http_response_code(403);
    exit();
}

include "../control/common.php";
include "../model/business/db.php";

$nameError=$emailError=$phoneError=$passwordError=$confirmError=$businessNameError=$businessTypeError=$addressError=$districtError=$contactError=$businessEmailError=$descriptionError=$hasError=$message="";

$owner_name=$owner_email=$owner_phone=$password=$confirm_password=$business_name=$business_type=$address=$district=$contact_number=$business_email=$description="";

if (isset($_POST["submit"])) {
    checkToken();

    $owner_name = trim($_POST["owner_name"] ?? "");
    $owner_email = trim($_POST["owner_email"] ?? "");
    $owner_phone = trim($_POST["owner_phone"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm_password = $_POST["confirm_password"] ?? "";
    $business_name = trim($_POST["business_name"] ?? "");
    $business_type = trim($_POST["business_type"] ?? "");
    $address = trim($_POST["address"] ?? "");
    $district = trim($_POST["district"] ?? "");
    $contact_number = trim($_POST["contact_number"] ?? "");
    $business_email = trim($_POST["business_email"] ?? "");
    $description = trim($_POST["description"] ?? "");

    if (strlen($owner_name)<3 || strlen($owner_name)>120 || !preg_match("/^[A-Za-z ]+$/",$owner_name)) {
        $nameError = "Use 3-120 letters and spaces.";
        $hasError=1;
    }
    if (!filter_var($owner_email,FILTER_VALIDATE_EMAIL) || strlen($owner_email)>190) {
        $emailError = "Enter a valid email.";
        $hasError=1;
    }
    if (!preg_match("/^01[3-9][0-9]{8}$/D",$owner_phone)) {
        $phoneError = "Enter an 11-digit Bangladesh mobile number.";
        $hasError=1;
    }
    if (strlen($password)<8 || strlen($password)>72 || !preg_match("/[0-9]/",$password)) {
        $passwordError = "Use 8-72 characters and at least one number.";
        $hasError=1;
    }
    if ($password !== $confirm_password) {
        $confirmError = "Passwords do not match.";
        $hasError=1;
    }
    if (strlen($business_name)<3 || strlen($business_name)>255) {
        $businessNameError = "Enter a business name (3-255 characters).";
        $hasError=1;
    }
    if (!in_array($business_type,array("Hotel","Resort","Restaurant","Other"),true)) {
        $businessTypeError = "Choose a valid business type.";
        $hasError=1;
    }
    if (strlen($address)<8 || strlen($address)>10000) {
        $addressError = "Enter a valid address (at least 8 characters).";
        $hasError=1;
    }
    if (!in_array($district,districts(),true)) {
        $districtError = "Choose a valid district.";
        $hasError=1;
    }
    if (!preg_match("/^01[3-9][0-9]{8}$/D",$contact_number)) {
        $contactError = "Enter a valid Bangladesh mobile number.";
        $hasError=1;
    }
    if ($business_email != "" && (!filter_var($business_email,FILTER_VALIDATE_EMAIL) || strlen($business_email)>255)) {
        $businessEmailError = "Enter a valid business email.";
        $hasError=1;
    }
    if (strlen($description)<20 || strlen($description)>10000) {
        $descriptionError = "Enter a description (at least 20 characters).";
        $hasError=1;
    }
    if (empty($hasError)) {
        $mydb = new mydb();
        $conobj = $mydb->openConn();
        $result = $mydb->getUserByEmail($conobj, "users", $owner_email);
        if ($result->num_rows > 0) {
            $emailError = "Email already registered.";
            $hasError=1;
            $message = $emailError;
        } else {
            try {
                $conobj->begin_transaction();
                $id = $mydb->insertUser($conobj, "users", $owner_name, $owner_email, password_hash($password, PASSWORD_DEFAULT), "Hotel & Restaurant Owner", $owner_phone, $district);
                $image = uploadImage("business_photo", $message);
                if ($message != "") throw new Exception($message);
                $additional = uploadImage("additional_photo", $message);
                if ($message != "") throw new Exception($message);
                $facilities = "";
                $hours = "";
                $business_id = $mydb->insertBusiness($conobj, "businesses", $id, $business_name, $business_type, $district, $address, $contact_number, $business_email, $description, $facilities, $hours, $image);
                $mydb->updateBusinessDetails($conobj, "businesses", $business_id, $id, "", 0, "", 0, $additional);
                $conobj->commit();
                $mydb->closeConn($conobj);
                header("Location: ../view/login.php?registered=1");
                exit();
            } catch (Exception $ex) {
                $conobj->rollback();
                $hasError=1;
                if ($message == "") $message = "Could not register. Check the fields and try again.";
            }

        }
        $mydb->closeConn($conobj);
    } else {
        if ($message == "") $message = "Please correct the errors shown above.";
    }

}

?>
