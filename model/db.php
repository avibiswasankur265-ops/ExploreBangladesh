<?php
class mydb
{
    function openConn()
    {
        if (!class_exists("mysqli")) {
            $this->connectionError();
        }
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        try {
            $conn = new mysqli("localhost", "root", "", "explore_bangladesh");
            $conn->set_charset("utf8mb4");
            return $conn;
        } catch (mysqli_sql_exception $ex) {
            $this->connectionError();
        }
    }

    function connectionError()
    {
        http_response_code(503);
        $message = "Database unavailable. Enable MySQLi, start MySQL and import explore_bangladesh.sql.";
        if (strpos(implode(" ", headers_list()), "application/json") !== false) {
            echo json_encode(array("success"=>false,"message"=>$message,"data"=>array()));
        } else echo $message;
        exit;
    }

    function getUserByID($conn, $table, $id)
    {
        $sql = "SELECT role,status FROM $table WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $id);
        $stmt->execute();
        return $stmt->get_result();
    }

    function getDestinations($conn, $table)
    {
        $sql = "SELECT * FROM $table ORDER BY id DESC";
        return $conn->query($sql);
    }

    function getPublicBusinesses($conn, $table)
    {
        $sql = "SELECT b.*,u.full_name FROM $table b JOIN users u ON b.user_id=u.id WHERE u.status='Active' AND u.verified='Approved'";
        return $conn->query($sql);
    }

    function getPublicPackages($conn, $table)
    {
        $sql = "SELECT p.*,u.full_name FROM $table p JOIN users u ON p.user_id=u.id WHERE u.status='Active' AND u.verified='Approved' AND p.availability='Available' AND p.available_date>=CURDATE()";
        return $conn->query($sql);
    }

    function getPublicOffers($conn, $table)
    {
        $sql = "SELECT o.*,b.name AS business_name FROM $table o JOIN businesses b ON o.business_id=b.id AND o.user_id=b.user_id JOIN users u ON o.user_id=u.id WHERE u.status='Active' AND u.verified='Approved' AND o.status='Active' AND CURDATE() BETWEEN o.start_date AND o.end_date";
        return $conn->query($sql);
    }

    function getPublicGuidePosts($conn, $table)
    {
        $sql = "SELECT p.*,u.full_name FROM $table p JOIN users u ON p.user_id=u.id WHERE u.status='Active' AND u.verified='Approved'";
        return $conn->query($sql);
    }

    function getPublicStories($conn, $table)
    {
        $sql = "SELECT p.*,u.full_name FROM $table p JOIN users u ON p.user_id=u.id WHERE u.status='Active'";
        return $conn->query($sql);
    }

    public function checkLogin($conn, $table, $email, $password)
    {
        $sql = "SELECT id,full_name,email,password,role,status FROM $table WHERE email=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows == 1) {
            $row = $result->fetch_assoc();

            if (password_verify($password, $row["password"])) {
                return $row;
            }
        }

        return false;
    }

    function closeConn($conn)
    {
        $conn->close();
    }
}

?>
