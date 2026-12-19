<?php
$requiredRole = "Administrator";
$roleFolder = "admin";
include __DIR__ . "/../common/session_control.php";

$message = "";
if (isset($_POST["decision"])) {
    checkToken();
    $id=(int)trim($_POST["id"] ?? "");
    $decision=trim($_POST["decision"] ?? "");
    if (in_array($decision,array("Approved","Rejected"))) {
        try {
            $conobj->begin_transaction();
            $result=$mydb->getAdminRequestByID($conobj,"admin_access_requests",$id);
            $row=$result->fetch_assoc();
            if (!$row) throw new Exception("Request not pending.");
            if ($decision=="Approved") {
                $result=$mydb->getUserByEmail($conobj,"users",$row["email"]);
                if ($result->num_rows>0) throw new Exception("Email already registered; reject this request.");
                $mydb->insertUser($conobj,"users",$row["full_name"],$row["email"],$row["password"],"Administrator",$row["phone"],"",$row["specialization"],$row["introduction"]);
            }
            $mydb->updateAdminRequest($conobj,"admin_access_requests",$id,$decision);
            $conobj->commit();
            $message="Request ".strtolower($decision).".";
        } catch (Exception $ex) {
            $conobj->rollback();
            $message="Could not process request. It may already be processed or the email may exist.";
        }

    }
}
$result=$mydb->getAdminRequests($conobj,"admin_access_requests");
$mydb->closeConn($conobj);
?>
