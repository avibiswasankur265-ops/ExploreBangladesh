<?php

if (basename($_SERVER["SCRIPT_NAME"]) == "login_control.php") {
    http_response_code(403);
    exit();
}

include "../control/common.php";
include "../model/db.php";

$emailError=$passwordError=$typeError=$hasError=$message="";

$email = $_COOKIE["remember_email"] ?? "";
$password = "";
$account_type = $_COOKIE["remember_role"] ?? "";
if (!is_string($email)) {
    $email = "";
}
if (!is_string($account_type)) {
    $account_type = "";
}
if (isset($_GET["registered"])) $message = "Registration successful. You can now log in.";

if (isset($_POST["login"])) {
    checkToken();

    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $account_type = trim($_POST["account_type"] ?? "");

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
        $mydb = new mydb();
        $conobj = $mydb->openConn();
        $row = $mydb->checkLogin($conobj, "users", $email, $password);
        $mydb->closeConn($conobj);
        if (!$row || $row["role"] != $account_type || $row["status"] != "Active") {
            $message = "Incorrect login details, account type or inactive account.";
            $hasError=1;
        } else {
            session_regenerate_id(true);
            $_SESSION["email"] = $row["email"];
            $_SESSION["user_id"] = $row["id"];
            $_SESSION["full_name"] = $row["full_name"];
            $_SESSION["role"] = $row["role"];
            $_SESSION["csrf"] = bin2hex(random_bytes(32));
            $expiry = isset($_POST["remember"]) ? time()+604800 : time()-3600;
            setcookie("remember_email", $email, $expiry, "", "", false, true);
            setcookie("remember_role", $account_type, $expiry, "", "", false, true);
            if ($account_type == "Traveler") {
                header("Location: ../view/traveler/travelerdashboard.php");
            } elseif ($account_type == "Tour Guide") {
                header("Location: ../view/tourguide/guidedashboard.php");
            } elseif ($account_type == "Hotel & Restaurant Owner") {
                header("Location: ../view/business/businessdashboard.php");
            } else {
                header("Location: ../view/admin/admindashboard.php");
            }
            exit();
        }

    } else {
        $message = "Please correct the errors shown above.";
    }

}

?>
