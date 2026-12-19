<?php
if (basename($_SERVER["SCRIPT_NAME"]) == "registration_tourguide_control.php") {
    http_response_code(403);
    exit();
}
include "../control/common.php";
include "../model/tourguide/db.php";
$nameError=$emailError=$phoneError=$districtError=$passwordError=$confirmError=$message="";
$experienceError=$languagesError="";
$genderError=$specializationError=$introductionError="";
$genders=array("Male", "Female", "Other", "Prefer not to say");
$specializations=array("Adventure Tours", "Nature Tours", "Heritage Tours", "Cultural Tours", "City Tours", "Other");
$hasError=0;
if (isset($_POST["submit"])) {
    checkToken();
    $full_name = trim($_POST["full_name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $district = trim($_POST["district"] ?? "");
    $experience = trim($_POST["experience"] ?? "");
    $languages = trim($_POST["languages"] ?? "");
    $gender = trim($_POST["gender"] ?? "");
    $specialization = trim($_POST["specialization"] ?? "");
    $introduction = trim($_POST["introduction"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm_password = $_POST["confirm_password"] ?? "";
    if (strlen($full_name)<3 || strlen($full_name)>120 || !preg_match("/^[A-Za-z ]+$/", $full_name)) {
        $nameError="Enter a valid name."; $hasError=1;
    }
    if (!filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($email)>190) {
        $emailError="Enter a valid email."; $hasError=1;
    }
    if (!preg_match("/^01[3-9][0-9]{8}$/D",$phone)) {
        $phoneError="Enter a valid Bangladesh mobile number."; $hasError=1;
    }
    if (!in_array($district,districts(),true)) {
        $districtError="Choose a district."; $hasError=1;
    }
    if (!ctype_digit($experience) || (int)$experience>60) {
        $experienceError="Enter whole years from 0 to 60."; $hasError=1;
    }
    if (empty($languages) || strlen($languages)>200) {
        $languagesError="Enter languages (up to 200 characters)."; $hasError=1;
    }
    if ($gender !== "" && !in_array($gender,$genders,true)) {
        $genderError="Choose a valid gender."; $hasError=1;
    }
    if ($specialization !== "" && !in_array($specialization,$specializations,true)) {
        $specializationError="Choose a valid specialization."; $hasError=1;
    }
    if (strlen($introduction)>1000) {
        $introductionError="Enter up to 1000 characters."; $hasError=1;
    }
    if (strlen($password)<8 || strlen($password)>72 || !preg_match("/[0-9]/",$password)) {
        $passwordError="Use 8-72 characters and a number."; $hasError=1;
    }
    if ($password !== $confirm_password) {
        $confirmError="Passwords do not match."; $hasError=1;
    }
    if (!$hasError) {
        $mydb = new mydb();
        $conobj = $mydb->openConn();
        $result = $mydb->getUserByEmail($conobj,"users",$email);
        if ($result->num_rows>0) {
            $emailError="Email already registered.";
        } else {
            try {
                $mydb->insertUser($conobj,"users",$full_name,$email,password_hash($password,PASSWORD_DEFAULT),"Tour Guide",$phone,$district,(int)$experience,$languages,$gender,$specialization,$introduction);
                $mydb->closeConn($conobj);
                header("Location: login.php?registered=1");
                exit();
            } catch (mysqli_sql_exception $ex) {
                $message="Could not register. Try another email.";
            }
        }
        $mydb->closeConn($conobj);
    }
}
?>
