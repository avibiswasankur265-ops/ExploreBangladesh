<?php
if (basename($_SERVER["SCRIPT_NAME"]) == "traveler_registration_control.php") {
    http_response_code(403);
    exit();
}
include "../control/common.php";
include "../model/traveler/db.php";
$nameError=$emailError=$phoneError=$districtError=$passwordError=$confirmError=$message="";
$preferenceError="";
$preferences=array("Beach", "Hills", "Nature", "History", "Culture");
$genderError=$destinationsError=$introductionError="";
$genders=array("Male", "Female", "Other", "Prefer not to say");
$hasError=0;
if (isset($_POST["submit"])) {
    checkToken();
    $full_name = trim($_POST["full_name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $district = trim($_POST["home_district"] ?? "");
    $preference = trim($_POST["preferences"] ?? "");
    $gender = trim($_POST["gender"] ?? "");
    $destinations = trim($_POST["destinations"] ?? "");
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
    if (!in_array($preference,$preferences,true)) {
        $preferenceError="Choose a travel type."; $hasError=1;
    }
    if ($gender !== "" && !in_array($gender,$genders,true)) {
        $genderError="Choose a valid gender."; $hasError=1;
    }
    if (strlen($destinations)>200) {
        $destinationsError="Enter up to 200 characters."; $hasError=1;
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
                $mydb->insertUser($conobj,"users",$full_name,$email,password_hash($password,PASSWORD_DEFAULT),"Traveler",$phone,$district,$preference,$gender,$destinations,$introduction);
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
