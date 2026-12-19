<?php
$requiredRole = "Hotel & Restaurant Owner";
$roleFolder = "business";
include __DIR__ . "/../common/session_control.php";

$message = "";
// Remember a non-sensitive dashboard shortcut for this role.
$shortcut = $_COOKIE["business_shortcut"] ?? "mybusinesses.php";
if (!in_array($shortcut, array("mybusinesses.php", "businessoffers.php"), true)) {
    $shortcut = "mybusinesses.php";
}
if (isset($_POST["save_preference"])) {
    checkToken();
    $page = trim($_POST["shortcut"] ?? "");
    if (in_array($page, array("mybusinesses.php", "businessoffers.php"), true)) {
        setcookie("business_shortcut", $page, time()+604800, "", "", false, true);
        $shortcut = $page;
        $message = "Dashboard shortcut saved for 7 days.";
    }
}

$businessResult=$mydb->getBusinesses($conobj,"businesses", $user_id);
$businessesCount=$businessResult->num_rows;
$result=$mydb->getOffers($conobj,"offers",$user_id);
$activeOffers=0;
while ($row=$result->fetch_assoc()) {
    if ($row["status"]=="Active" && $row["start_date"]<=date("Y-m-d") && $row["end_date"]>=date("Y-m-d")) $activeOffers++;
}
$mydb->closeConn($conobj);
?>
