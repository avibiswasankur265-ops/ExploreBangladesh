<?php
$requiredRole = "Hotel & Restaurant Owner";
$roleFolder = "business";
include __DIR__ . "/../common/session_control.php";

$nameError=$categoryError=$districtError=$addressError=$contactNumberError=$businessEmailError=$descriptionError=$facilitiesError=$hoursError=$message="";
$row = array();
$edit = false;
$id = 0;
if (isset($_GET["edit"]) && is_string($_GET["edit"]) && ctype_digit($_GET["edit"])) $id = (int)$_GET["edit"];
if (isset($_POST["update"]) || isset($_POST["delete"])) {
    $id = (int)($_POST["id"] ?? 0);
}
if (isset($_POST["submit"])) $id = 0;
if ($id > 0) {
    $result = $mydb->getBusinessByID($conobj, "businesses", $id, $user_id);
    $row = $result->fetch_assoc() ?: array();
    $edit = !empty($row);
    if (!$edit) $message = "Record not found.";
}
try {
    if (isset($_POST["delete"])) {
        checkToken();
        $result = $mydb->deleteBusinessByID($conobj, "businesses", $id, $user_id);
        $message = $result > 0 ? "Record deleted." : "Record not found.";
        $row = array();
        $edit = false;
    } elseif (isset($_POST["submit"]) || isset($_POST["update"])) {
        checkToken();
        $hasError = 0;
        if (isset($_POST["update"]) && !$edit) {
            $hasError = 1;
            $message = "Record not found.";
        }
        $name = trim($_POST["name"] ?? "");
        if ($name=="" || strlen($name)>255) {
            $nameError = "Invalid Business name.";
            $hasError=1;
        }
        $category = trim($_POST["category"] ?? "");
        if (!in_array($category, array("Hotel","Resort","Restaurant","Other"), true)) {
            $categoryError = "Invalid Business type.";
            $hasError=1;
        }
        $district = trim($_POST["district"] ?? "");
        if (!in_array($district, districts(), true)) {
            $districtError = "Invalid District.";
            $hasError=1;
        }
        $address = trim($_POST["address"] ?? "");
        if ($address=="" || strlen($address)>10000) {
            $addressError = "Invalid Address.";
            $hasError=1;
        }
        $contact_number = trim($_POST["contact_number"] ?? "");
        if (!preg_match("/^01[3-9][0-9]{8}$/D", $contact_number)) {
            $contactNumberError = "Invalid Contact number.";
            $hasError=1;
        }
        $business_email = trim($_POST["business_email"] ?? "");
        if ($business_email!="" && !filter_var($business_email, FILTER_VALIDATE_EMAIL)) {
            $businessEmailError = "Invalid Business email.";
            $hasError=1;
        }
        $description = trim($_POST["description"] ?? "");
        if ($description=="" || strlen($description)>10000) {
            $descriptionError = "Invalid Description.";
            $hasError=1;
        }
        $facilities = trim($_POST["facilities"] ?? "");
        if (strlen($facilities)>255) {
            $facilitiesError = "Invalid Facilities.";
            $hasError=1;
        }
        $hours = trim($_POST["hours"] ?? "");
        if (strlen($hours)>255) {
            $hoursError = "Invalid Opening hours.";
            $hasError=1;
        }
        $room_types=trim($_POST["room_types"] ?? "");
        $night_price=trim($_POST["night_price"] ?? "");
        $cuisine=trim($_POST["cuisine"] ?? "");
        $food_cost=trim($_POST["food_cost"] ?? "");
        if ($night_price == "") $night_price = 0;
        if ($food_cost == "") $food_cost = 0;
        if (!is_numeric($night_price) || $night_price<0 || $night_price>999999999 || !is_numeric($food_cost) || $food_cost<0 || $food_cost>999999999 || strlen($room_types)>255 || strlen($cuisine)>255) {
            $hasError=1;
            $message="Invalid service details.";
        }
        $image = $row["image"] ?? "";
        if (empty($hasError)) {
            $uploadError = "";
            $newImage = uploadImage("image", $uploadError);
            if ($uploadError != "") {
                $message = $uploadError;
                $hasError=1;
            }
            elseif ($newImage != "") $image = $newImage;
        }
        $additional = $row["additional_image"] ?? "";
        if (empty($hasError)) {
            $uploadError="";
            $newImage=uploadImage("additional_image",$uploadError);
            if ($uploadError!="") {
                $message=$uploadError;
                $hasError=1;
            }
            elseif ($newImage!="") $additional=$newImage;
        }
        if (empty($hasError)) {
            $conobj->begin_transaction();
            if (isset($_POST["update"])) {
                $mydb->updateBusinessByID($conobj, "businesses", $id, $user_id, $name, $category, $district, $address, $contact_number, $business_email, $description, $facilities, $hours, $image);
                $message = "Record updated.";
            } else {
                $id = $mydb->insertBusiness($conobj, "businesses", $user_id, $name, $category, $district, $address, $contact_number, $business_email, $description, $facilities, $hours, $image);
                $message = "Record added.";
            }
            $mydb->updateBusinessDetails($conobj,"businesses",$id,$user_id,$room_types,$night_price,$cuisine,$food_cost,$additional);
            $conobj->commit();
            $_SESSION["notice"] = $message;
            $mydb->closeConn($conobj);
            header("Location: mybusinesses.php");
            exit();
        }
        if ($hasError && $message == "") $message = "Please correct the errors shown above.";
    }
} catch (mysqli_sql_exception $ex) {
    $conobj->rollback();
    $message = "Could not save record. Check your input.";
}
if (isset($_POST["submit"]) || isset($_POST["update"])) {
    foreach (array("name","category","district","address","contact_number","business_email","description","facilities","hours","room_types","night_price","cuisine","food_cost") as $field) $row[$field]=trim($_POST[$field] ?? "");
}
if (isset($_SESSION["notice"])) {
    $message=$_SESSION["notice"]; unset($_SESSION["notice"]);
}
$result = $mydb->getBusinesses($conobj, "businesses", $user_id);
$mydb->closeConn($conobj);
?>
