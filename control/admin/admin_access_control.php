<?php

if (basename($_SERVER["SCRIPT_NAME"]) == "admin_access_control.php") {
    http_response_code(403);
    exit();
}

include "../control/common.php";
include "../model/admin/db.php";
$nameError=$emailError=$passwordError=$confirmError=$phoneError=$organizationError=$designationError=$employeeError=$roleError=$reasonError=$accuracyError=$hasError=$message="";
$specializationError=$introductionError="";
if (isset($_POST["submit"])) {
    checkToken();
    $name = trim($_POST["applicant_name"] ?? "");
    $email = trim($_POST["official_email"] ?? "");
    $password = $_POST["password"] ?? "";
    $phone = trim($_POST["phone"] ?? "");
    $organization = trim($_POST["organization"] ?? "");
    $designation = trim($_POST["designation"] ?? "");
    $employee_id = trim($_POST["employee_id"] ?? "");
    $requested_role = trim($_POST["requested_role"] ?? "");
    $reason = trim($_POST["reason"] ?? "");
    $specialization = trim($_POST["specialization"] ?? "");
    $introduction = trim($_POST["introduction"] ?? "");
    if (strlen($name) < 3 || strlen($name) > 120) {
        $nameError = "Enter a valid full name.";
        $hasError=1;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email)>190) {
        $emailError = "Enter a valid email address.";
        $hasError=1;
    }

    if (strlen($password) < 8 || strlen($password) > 72 || !preg_match("/[0-9]/", $password)) {
        $passwordError = "Use 8 to 72 characters and at least one number.";
        $hasError=1;
    }

    if ($password !== ($_POST["confirm_password"] ?? "")) {
        $confirmError = "Passwords do not match.";
        $hasError=1;
    }

    if (!preg_match("/^01[3-9][0-9]{8}$/D", $phone)) {
        $phoneError = "Enter an 11-digit Bangladesh mobile number.";
        $hasError=1;
    }

    if (empty($organization) || strlen($organization)>150) {
        $organizationError = "Enter an organization (up to 150 characters).";
        $hasError=1;
    }

    if (empty($designation) || strlen($designation)>150) {
        $designationError = "Enter a designation (up to 150 characters).";
        $hasError=1;
    }

    if (empty($employee_id) || strlen($employee_id)>100) {
        $employeeError = "Enter an employee ID (up to 100 characters).";
        $hasError=1;
    }

    if (!in_array($requested_role, array("Data Manager", "User Manager", "System Administrator"))) {
        $roleError = "Choose a valid role.";
        $hasError=1;
    }

    if (strlen($specialization)>200) {
        $specializationError = "Enter up to 200 characters.";
        $hasError=1;
    }

    if (strlen($introduction)>1000) {
        $introductionError = "Enter up to 1000 characters.";
        $hasError=1;
    }

    if (empty($reason) || strlen($reason)>2000) {
        $reasonError = "Enter a reason (up to 2000 characters).";
        $hasError=1;
    }

    if (!isset($_POST["confirm_accuracy"])) {
        $accuracyError = "Confirm that the information is accurate.";
        $hasError=1;
    }

    if (empty($hasError)) {
        $mydb = new mydb();
        $conobj = $mydb->openConn();
        $result = $mydb->getUserByEmail($conobj,"users",$email);
        if ($result->num_rows > 0) $message = "Email already registered.";
        else {
            try {
                $mydb->insertAdminRequest($conobj,"admin_access_requests",$name,$email,password_hash($password,PASSWORD_DEFAULT),$phone,$organization,$designation,$employee_id,$requested_role,$reason,$specialization,$introduction);
                $message = "Request submitted. An existing administrator must approve it before login.";
            } catch (mysqli_sql_exception $ex) {
                $message = "Could not submit request. Email may already have a request.";
            }

        }
        $mydb->closeConn($conobj);
    }
}
?>
