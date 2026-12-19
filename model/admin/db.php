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

    function getUserByEmail($conn, $table, $email)
    {
        $sql = "SELECT id FROM $table WHERE email=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        return $stmt->get_result();
    }

    function getUserByID($conn, $table, $id)
    {
        $sql = "SELECT id,full_name,role,status FROM $table WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $id);
        $stmt->execute();
        return $stmt->get_result();
    }

    function insertUser($conn, $table, $full_name, $email, $password, $role, $phone, $district, $specialization, $introduction)
    {
        $sql = "INSERT INTO $table (full_name,email,password,role,phone,district,specialization,introduction) VALUES (?,?,?,?,?,?,?,?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssssss", $full_name, $email, $password, $role, $phone, $district, $specialization, $introduction);
        $stmt->execute();
        return $conn->insert_id;
    }

    function insertDestination($conn, $table, $name, $district, $description, $image)
    {
        $sql = "INSERT INTO $table (name,district,description,image) VALUES (?,?,?,?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssss", $name, $district, $description, $image);
        $stmt->execute();
        return $conn->insert_id;
    }

    function getDestinations($conn, $table)
    {
        $sql = "SELECT * FROM $table ORDER BY id DESC";
        return $conn->query($sql);
    }

    function getDestinationByID($conn, $table, $id)
    {
        $sql = "SELECT * FROM $table WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $id);
        $stmt->execute();
        return $stmt->get_result();
    }

    function updateDestinationByID($conn, $table, $id, $name, $district, $description, $image)
    {
        $sql = "UPDATE $table SET name=?,district=?,description=?,image=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssss", $name, $district, $description, $image, $id);
        $stmt->execute();
        return $stmt->affected_rows;
    }

    function deleteDestinationByID($conn, $table, $id)
    {
        $sql = "DELETE FROM $table WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $id);
        $stmt->execute();
        return $stmt->affected_rows;
    }

    function insertAdminRequest($conn, $table, $full_name, $email, $password, $phone, $organization, $designation, $employee_id, $requested_role, $reason, $specialization, $introduction)
    {
        $sql = "INSERT INTO $table (full_name,email,password,phone,organization,designation,employee_id,requested_role,reason,specialization,introduction) VALUES (?,?,?,?,?,?,?,?,?,?,?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssssssssss", $full_name, $email, $password, $phone, $organization, $designation, $employee_id, $requested_role, $reason, $specialization, $introduction);
        $stmt->execute();
        return $conn->insert_id;
    }

    function getAdminRequests($conn, $table)
    {
        $sql = "SELECT id,full_name,email,phone,organization,designation,employee_id,requested_role,reason,specialization,introduction,status FROM $table ORDER BY id DESC";
        return $conn->query($sql);
    }

    function getAdminRequestByID($conn, $table, $id)
    {
        $sql = "SELECT * FROM $table WHERE id=? AND status='Pending' FOR UPDATE";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $id);
        $stmt->execute();
        return $stmt->get_result();
    }

    function updateAdminRequest($conn, $table, $id, $status)
    {
        $sql = "UPDATE $table SET status=? WHERE id=? AND status='Pending'";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $status, $id);
        $stmt->execute();
        return $stmt->affected_rows;
    }

    function getUsers($conn, $table)
    {
        $sql = "SELECT id,full_name,email,role,status,verified FROM $table ORDER BY id DESC";
        return $conn->query($sql);
    }

    function searchUsers($conn, $table, $keyword, $role)
    {
        $sql = "SELECT id,full_name,email,role,status,verified FROM $table WHERE (full_name LIKE ? OR email LIKE ?) AND (role=? OR ?='') ORDER BY id DESC";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssss", $keyword, $keyword, $role, $role);
        $stmt->execute();
        return $stmt->get_result();
    }

    function updateUserStatus($conn, $table, $id, $status)
    {
        $sql = "UPDATE $table SET status=? WHERE id=? AND role!='Administrator'";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $status, $id);
        $stmt->execute();
        return $stmt->affected_rows;
    }

    function verifyUser($conn, $table, $id, $verified)
    {
        $sql = "UPDATE $table SET verified=? WHERE id=? AND role IN ('Tour Guide','Hotel & Restaurant Owner')";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $verified, $id);
        $stmt->execute();
        return $stmt->affected_rows;
    }

    function closeConn($conn)
    {
        $conn->close();
    }
}

?>
