<?php
if (substr(basename($_SERVER["SCRIPT_NAME"]), -12) == "_control.php") {
    http_response_code(403);
    exit();
}
include __DIR__ . "/../common.php";
include __DIR__ . "/../../model/" . $roleFolder . "/db.php";

if (!isset($_SESSION["user_id"]) || ($_SESSION["role"] ?? "") != $requiredRole) {
    header("Location: ../login.php");
    exit();
}
$mydb = new mydb();
$conobj = $mydb->openConn();
$result = $mydb->getUserByID($conobj, "users", $_SESSION["user_id"]);
$user = $result->fetch_assoc();
if (!$user || $user["status"] != "Active" || $user["role"] != $requiredRole) {
    $mydb->closeConn($conobj);
    header("Location: ../login.php");
    exit();
}
$user_id = $user["id"];
?>
