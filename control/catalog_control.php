<?php

if (basename($_SERVER["SCRIPT_NAME"]) == "catalog_control.php") {
    http_response_code(403);
    exit();
}

include "../control/common.php";
include "../model/db.php";
$keyword = "";
if (isset($_GET["q"]) && is_string($_GET["q"])) {
    $keyword = trim($_GET["q"]);
}
$mydb=new mydb();
$conobj=$mydb->openConn();
$isTraveler=false;
if (isset($_SESSION["user_id"]) && $_SESSION["role"] == "Traveler") {
    $result = $mydb->getUserByID($conobj, "users", $_SESSION["user_id"]);
    $user = $result->fetch_assoc();
    if ($user && $user["status"] == "Active" && $user["role"] == "Traveler") {
        $isTraveler = true;
    }
}
$destinations=$mydb->getDestinations($conobj,"destinations");
$businesses=$mydb->getPublicBusinesses($conobj,"businesses");
$offers=$mydb->getPublicOffers($conobj,"offers");
$tour_packages=$mydb->getPublicPackages($conobj,"tour_packages");
$guide_posts=$mydb->getPublicGuidePosts($conobj,"guide_posts");
$travel_stories=$mydb->getPublicStories($conobj,"travel_stories");
$mydb->closeConn($conobj);
?>
