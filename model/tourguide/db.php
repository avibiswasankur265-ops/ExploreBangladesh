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
        $sql = "SELECT id,full_name,role,status,verified,experience,languages FROM $table WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $id);
        $stmt->execute();
        return $stmt->get_result();
    }

    function insertUser($conn, $table, $full_name, $email, $password, $role, $phone, $district, $experience, $languages, $gender, $specialization, $introduction)
    {
        $sql = "INSERT INTO $table (full_name,email,password,role,phone,district,experience,languages,gender,specialization,introduction) VALUES (?,?,?,?,?,?,?,?,?,?,?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssssissss", $full_name, $email, $password, $role, $phone, $district, $experience, $languages, $gender, $specialization, $introduction);
        $stmt->execute();
        return $conn->insert_id;
    }

    function insertTourPackage($conn, $table, $user_id, $title, $destination, $district, $description, $duration, $price, $tourists, $available_date, $availability, $image)
    {
        $sql = "INSERT INTO $table (user_id,title,destination,district,description,duration,price,tourists,available_date,availability,image) VALUES (?,?,?,?,?,?,?,?,?,?,?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssssssssss", $user_id, $title, $destination, $district, $description, $duration, $price, $tourists, $available_date, $availability, $image);
        $stmt->execute();
        return $conn->insert_id;
    }

    function getTourPackages($conn, $table, $user_id)
    {
        $sql = "SELECT * FROM $table WHERE user_id=? ORDER BY id DESC";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $user_id);
        $stmt->execute();
        return $stmt->get_result();
    }

    function getTourPackageByID($conn, $table, $id, $user_id)
    {
        $sql = "SELECT * FROM $table WHERE id=? AND user_id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $id, $user_id);
        $stmt->execute();
        return $stmt->get_result();
    }

    function updateTourPackageByID($conn, $table, $id, $user_id, $title, $destination, $district, $description, $duration, $price, $tourists, $available_date, $availability, $image)
    {
        $sql = "UPDATE $table SET title=?,destination=?,district=?,description=?,duration=?,price=?,tourists=?,available_date=?,availability=?,image=? WHERE id=? AND user_id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssssssssss", $title, $destination, $district, $description, $duration, $price, $tourists, $available_date, $availability, $image, $id, $user_id);
        $stmt->execute();
        return $stmt->affected_rows;
    }

    function deleteTourPackageByID($conn, $table, $id, $user_id)
    {
        $sql = "DELETE FROM $table WHERE id=? AND user_id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $id, $user_id);
        $stmt->execute();
        return $stmt->affected_rows;
    }

    function insertGuidePost($conn, $table, $user_id, $title, $description, $image)
    {
        $sql = "INSERT INTO $table (user_id,title,description,image) VALUES (?,?,?,?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssss", $user_id, $title, $description, $image);
        $stmt->execute();
        return $conn->insert_id;
    }

    function getGuidePosts($conn, $table, $user_id)
    {
        $sql = "SELECT * FROM $table WHERE user_id=? ORDER BY id DESC";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $user_id);
        $stmt->execute();
        return $stmt->get_result();
    }

    function getGuidePostByID($conn, $table, $id, $user_id)
    {
        $sql = "SELECT * FROM $table WHERE id=? AND user_id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $id, $user_id);
        $stmt->execute();
        return $stmt->get_result();
    }

    function updateGuidePostByID($conn, $table, $id, $user_id, $title, $description, $image)
    {
        $sql = "UPDATE $table SET title=?,description=?,image=? WHERE id=? AND user_id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssss", $title, $description, $image, $id, $user_id);
        $stmt->execute();
        return $stmt->affected_rows;
    }

    function deleteGuidePostByID($conn, $table, $id, $user_id)
    {
        $sql = "DELETE FROM $table WHERE id=? AND user_id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $id, $user_id);
        $stmt->execute();
        return $stmt->affected_rows;
    }

    function searchPackages($conn, $table, $user_id, $keyword)
    {
        $sql = "SELECT id,title,destination,price,availability FROM $table WHERE user_id=? AND (title LIKE ? OR destination LIKE ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sss", $user_id, $keyword, $keyword);
        $stmt->execute();
        return $stmt->get_result();
    }

    function closeConn($conn)
    {
        $conn->close();
    }
}

?>
