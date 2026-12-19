<?php
$requiredRole = "Hotel & Restaurant Owner";
$roleFolder = "business";
include __DIR__ . "/../common/session_control.php";

$businessIdError=$titleError=$descriptionError=$originalPriceError=$discountError=$startDateError=$endDateError=$statusError=$message="";
$row = array();
$edit = false;
$id = 0;
if (isset($_GET["edit"]) && is_string($_GET["edit"]) && ctype_digit($_GET["edit"])) $id = (int)$_GET["edit"];
if (isset($_POST["update"]) || isset($_POST["delete"])) {
    $id = (int)($_POST["id"] ?? 0);
}
if (isset($_POST["submit"])) $id = 0;
if ($id > 0) {
    $result = $mydb->getOfferByID($conobj, "offers", $id, $user_id);
    $row = $result->fetch_assoc() ?: array();
    $edit = !empty($row);
    if (!$edit) $message = "Record not found.";
}
try {
    if (isset($_POST["delete"])) {
        checkToken();
        $result = $mydb->deleteOfferByID($conobj, "offers", $id, $user_id);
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
        $business_id = trim($_POST["business_id"] ?? "");
        if (!ctype_digit($business_id) || $business_id<1) {
            $businessIdError = "Invalid Business.";
            $hasError=1;
        }
        $result = $mydb->getBusinessByID($conobj, "businesses", $business_id, $user_id);
        $businessRow = $result->fetch_assoc();
        if (!$businessRow) {
            $hasError=1;
            $message="Choose an eligible business you own.";
        }
        $title = trim($_POST["title"] ?? "");
        if ($title=="" || strlen($title)>255) {
            $titleError = "Invalid Offer title.";
            $hasError=1;
        }
        $description = trim($_POST["description"] ?? "");
        if ($description=="" || strlen($description)>10000) {
            $descriptionError = "Invalid Description.";
            $hasError=1;
        }
        $original_price = trim($_POST["original_price"] ?? "");
        if (!is_numeric($original_price) || $original_price<0 || $original_price>999999999) {
            $originalPriceError = "Invalid Original price (BDT).";
            $hasError=1;
        }
        $discount = trim($_POST["discount"] ?? "");
        if (!is_numeric($discount) || $discount<0 || $discount>100) {
            $discountError = "Invalid Discount percent.";
            $hasError=1;
        }
        $start_date = trim($_POST["start_date"] ?? "");
        if (!validDate($start_date)) {
            $startDateError = "Invalid Start date.";
            $hasError=1;
        }
        $end_date = trim($_POST["end_date"] ?? "");
        if (!validDate($end_date)) {
            $endDateError = "Invalid Expiration date.";
            $hasError=1;
        }
        $status = trim($_POST["status"] ?? "");
        if (!in_array($status, array("Active","Inactive"), true)) {
            $statusError = "Invalid Status.";
            $hasError=1;
        }
        if ($start_date > $end_date) {
            $hasError=1;
            $message="Expiration must be after the start date.";
        }
        $discounted_price = round((float)$original_price * (1-(float)$discount/100),2);
        if (empty($hasError)) {
            if (isset($_POST["update"])) {
                $mydb->updateOfferByID($conobj, "offers", $id, $user_id, $business_id, $title, $description, $original_price, $discount, $start_date, $end_date, $status, $discounted_price);
                $message = "Record updated.";
            } else {
                $mydb->insertOffer($conobj, "offers", $user_id, $business_id, $title, $description, $original_price, $discount, $start_date, $end_date, $status, $discounted_price);
                $message = "Record added.";
            }
            $_SESSION["notice"] = $message;
            $mydb->closeConn($conobj);
            header("Location: businessoffers.php");
            exit();
        }
        if ($hasError && $message == "") $message = "Please correct the errors shown above.";
    }
} catch (mysqli_sql_exception $ex) {
    $message = "Could not save record. Check your input.";
}
if (isset($_POST["submit"]) || isset($_POST["update"])) {
    foreach (array("business_id","title","description","original_price","discount","start_date","end_date","status") as $field) $row[$field]=trim($_POST[$field] ?? "");
}
if (isset($_SESSION["notice"])) {
    $message=$_SESSION["notice"]; unset($_SESSION["notice"]);
}
$businessOptions = array();
$result = $mydb->getBusinesses($conobj,"businesses",$user_id);
while ($option = $result->fetch_assoc()) {
    $businessOptions[] = $option;
}
$result = $mydb->getOffers($conobj, "offers", $user_id);
$mydb->closeConn($conobj);
?>
