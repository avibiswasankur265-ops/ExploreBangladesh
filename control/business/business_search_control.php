<?php
header("Content-Type: application/json; charset=utf-8");
include "../common.php";
include "../../model/business/db.php";
if(!isset($_SESSION["user_id"]) || $_SESSION["role"] != "Hotel & Restaurant Owner")
{
    http_response_code(403);
    echo json_encode(array("success"=>false,"message"=>"Access denied","data"=>array()));
    exit();
}

$mydb = new mydb();
$conobj = $mydb->openConn();
$result = $mydb->getUserByID($conobj, "users", $_SESSION["user_id"]);
$user = $result->fetch_assoc();

if (!$user || $user["status"] != "Active" || $user["role"] != "Hotel & Restaurant Owner") {
    $mydb->closeConn($conobj);
    http_response_code(403);
    echo json_encode(array("success"=>false,"message"=>"Access denied","data"=>array()));
    exit();
}

$searchkey = "";
if (isset($_GET["searchkey"]) && is_string($_GET["searchkey"])) {
    $searchkey = trim($_GET["searchkey"]);
}
$keyword = "%" . substr($searchkey, 0, 100) . "%";
$data=array();
try {
    $result = $mydb->searchOffers($conobj,"offers",$user["id"],$keyword);
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }

    }
    echo json_encode(array("success"=>true,"message"=>"Search completed","data"=>$data), JSON_INVALID_UTF8_SUBSTITUTE);
} catch (mysqli_sql_exception $ex) {
    http_response_code(500);
    echo json_encode(array("success"=>false,"message"=>"Search failed","data"=>array()));
}
$mydb->closeConn($conobj);
?>
