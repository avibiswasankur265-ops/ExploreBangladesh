<?php

$errors = array();
$success = "";


function old($name)
{
    if (isset($_POST[$name])) {
        return htmlspecialchars($_POST[$name]);
    }
    return "";
}


function showError($errors, $name)
{
    if (isset($errors[$name])) {
        echo '<span class="error">' . htmlspecialchars($errors[$name]) . '</span>';
    }
}

if (isset($_POST["reset"])) {
    header("Location: registration.php");
    exit;
}

if (isset($_POST["submit_registration"])) {

    // ---------- Personal information ----------
    $full_name = isset($_POST["full_name"]) ? trim($_POST["full_name"]) : "";
    if (empty($full_name)) {
        $errors["full_name"] = "Name cannot be empty";
    } elseif (strlen($full_name) < 5) {
        $errors["full_name"] = "Name must contain at least 5 characters";
    } elseif (!preg_match("/^[A-Za-z ]+$/", $full_name)) {
        $errors["full_name"] = "Name should contain only letters";
    }

    $email = isset($_POST["email"]) ? trim($_POST["email"]) : "";
    if (empty($email)) {
        $errors["email"] = "Email cannot be empty";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "Enter a valid email address";
    }

    $phone = isset($_POST["phone"]) ? trim($_POST["phone"]) : "";
    if (empty($phone)) {
        $errors["phone"] = "Phone number cannot be empty";
    } elseif (!preg_match("/^01[3-9][0-9]{8}$/", $phone)) {
        $errors["phone"] = "Enter a valid 11-digit phone number";
    }

    $district = isset($_POST["district"]) ? trim($_POST["district"]) : "";
    if (empty($district)) {
        $errors["district"] = "District cannot be empty";
    }

    // Optional gender: if selected, it must be one of the given values
    if (isset($_POST["gender"]) && !in_array($_POST["gender"], array("Male", "Female", "Other"))) {
        $errors["gender"] = "Please select a valid gender";
    }

    $address = isset($_POST["address"]) ? trim($_POST["address"]) : "";
    if (empty($address)) {
        $errors["address"] = "Address cannot be empty";
    }

    // ---------- Account information ----------
    $password = isset($_POST["password"]) ? $_POST["password"] : "";
    if (empty($password)) {
        $errors["password"] = "Password cannot be empty";
    } elseif (strlen($password) < 6) {
        $errors["password"] = "Password must contain at least 6 characters";
    } elseif (!preg_match("/[0-9]/", $password)) {
        $errors["password"] = "Password must contain at least one number";
    }

    $confirm_password = isset($_POST["confirm_password"]) ? $_POST["confirm_password"] : "";
    if (empty($confirm_password)) {
        $errors["confirm_password"] = "Confirm password cannot be empty";
    } elseif (strcmp($password, $confirm_password) != 0) {
        $errors["confirm_password"] = "Passwords do not match";
    }

    // ---------- Professional information ----------
    $experience = isset($_POST["experience"]) ? trim($_POST["experience"]) : "";
    if ($experience === "") {
        $errors["experience"] = "Experience cannot be empty";
    } elseif (!ctype_digit($experience)) {
        $errors["experience"] = "Experience must be a valid number";
    }

    $languages = isset($_POST["languages"]) ? trim($_POST["languages"]) : "";
    if (empty($languages)) {
        $errors["languages"] = "Languages cannot be empty";
    }

    $specializations = array("Beach tourism", "Hill and mountain tourism", "Nature and wildlife tourism", "Historical tourism", "Cultural tourism", "Adventure tourism", "Other");
    $specialization = isset($_POST["specialization"]) ? $_POST["specialization"] : "";
    if (empty($specialization)) {
        $errors["specialization"] = "Please choose a specialization";
    } elseif (!in_array($specialization, $specializations)) {
        $errors["specialization"] = "Please select a valid specialization";
    }

    // ---------- Service information ----------
    $destinations = isset($_POST["destinations"]) ? trim($_POST["destinations"]) : "";
    if (empty($destinations)) {
        $errors["destinations"] = "Destinations cannot be empty";
    }

    $cost = isset($_POST["cost"]) ? trim($_POST["cost"]) : "";
    if ($cost === "") {
        $errors["cost"] = "Guiding cost cannot be empty";
    } elseif (!is_numeric($cost) || $cost < 0) {
        $errors["cost"] = "Guiding cost must be a valid non-negative number";
    }

    $duration = isset($_POST["duration"]) ? trim($_POST["duration"]) : "";
    if (empty($duration)) {
        $errors["duration"] = "Tour duration cannot be empty";
    }

    $tourists = isset($_POST["tourists"]) ? trim($_POST["tourists"]) : "";
    if ($tourists === "") {
        $errors["tourists"] = "Maximum number of tourists cannot be empty";
    } elseif (!ctype_digit($tourists) || $tourists < 1) {
        $errors["tourists"] = "Maximum number of tourists must be at least 1";
    }

    $bio = isset($_POST["bio"]) ? trim($_POST["bio"]) : "";
    if (empty($bio)) {
        $errors["bio"] = "Biography cannot be empty";
    }

    // ---------- Optional files ----------
    // Profile photo (optional): only checked if a file was chosen
    if (isset($_FILES["photo"]) && $_FILES["photo"]["error"] != UPLOAD_ERR_NO_FILE) {
        if ($_FILES["photo"]["error"] != UPLOAD_ERR_OK) {
            $errors["photo"] = "Photo upload failed, please try again";
        } else {
            $allowedTypes = array("image/jpeg", "image/png", "image/gif", "image/webp");
            if (!in_array(mime_content_type($_FILES["photo"]["tmp_name"]), $allowedTypes)) {
                $errors["photo"] = "Photo must be a JPG, PNG, GIF or WEBP image";
            }
        }
    }

    // Identification document (optional): only checked if a file was chosen
    if (isset($_FILES["identity"]) && $_FILES["identity"]["error"] != UPLOAD_ERR_NO_FILE) {
        if ($_FILES["identity"]["error"] != UPLOAD_ERR_OK) {
            $errors["identity"] = "Document upload failed, please try again";
        } else {
            $allowedTypes = array("application/pdf", "image/jpeg", "image/png");
            if (!in_array(mime_content_type($_FILES["identity"]["tmp_name"]), $allowedTypes)) {
                $errors["identity"] = "Document must be a PDF, JPG or PNG file";
            }
        }
    }

    if (count($errors) == 0) {
        $success = "Registration Successful!";
    }
}
?>
