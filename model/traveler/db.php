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
        $sql = "SELECT id,full_name,role,status,preferences FROM $table WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $id);
        $stmt->execute();
        return $stmt->get_result();
    }

    function insertUser($conn, $table, $full_name, $email, $password, $role, $phone, $district, $preference, $gender, $destinations, $introduction)
    {
        $sql = "INSERT INTO $table (full_name,email,password,role,phone,district,preferences,gender,destinations,introduction) VALUES (?,?,?,?,?,?,?,?,?,?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssssssss", $full_name, $email, $password, $role, $phone, $district, $preference, $gender, $destinations, $introduction);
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

    function insertWishlist($conn, $table, $user_id, $destination_id)
    {
        $sql = "INSERT INTO $table (user_id,destination_id) VALUES (?,?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $user_id, $destination_id);
        $stmt->execute();
        return $conn->insert_id;
    }

    function getWishlists($conn, $table, $user_id)
    {
        $sql = "SELECT * FROM $table WHERE user_id=? ORDER BY id DESC";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $user_id);
        $stmt->execute();
        return $stmt->get_result();
    }

    function getWishlistByID($conn, $table, $id, $user_id)
    {
        $sql = "SELECT * FROM $table WHERE id=? AND user_id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $id, $user_id);
        $stmt->execute();
        return $stmt->get_result();
    }

    function updateWishlistByID($conn, $table, $id, $user_id, $destination_id)
    {
        $sql = "UPDATE $table SET destination_id=? WHERE id=? AND user_id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sss", $destination_id, $id, $user_id);
        $stmt->execute();
        return $stmt->affected_rows;
    }

    function deleteWishlistByID($conn, $table, $id, $user_id)
    {
        $sql = "DELETE FROM $table WHERE id=? AND user_id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $id, $user_id);
        $stmt->execute();
        return $stmt->affected_rows;
    }

    function insertTravelStory($conn, $table, $user_id, $title, $description, $image)
    {
        $sql = "INSERT INTO $table (user_id,title,description,image) VALUES (?,?,?,?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssss", $user_id, $title, $description, $image);
        $stmt->execute();
        return $conn->insert_id;
    }

    function getTravelStories($conn, $table, $user_id)
    {
        $sql = "SELECT * FROM $table WHERE user_id=? ORDER BY id DESC";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $user_id);
        $stmt->execute();
        return $stmt->get_result();
    }

    function getTravelStoryByID($conn, $table, $id, $user_id)
    {
        $sql = "SELECT * FROM $table WHERE id=? AND user_id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $id, $user_id);
        $stmt->execute();
        return $stmt->get_result();
    }

    function updateTravelStoryByID($conn, $table, $id, $user_id, $title, $description, $image)
    {
        $sql = "UPDATE $table SET title=?,description=?,image=? WHERE id=? AND user_id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssss", $title, $description, $image, $id, $user_id);
        $stmt->execute();
        return $stmt->affected_rows;
    }

    function deleteTravelStoryByID($conn, $table, $id, $user_id)
    {
        $sql = "DELETE FROM $table WHERE id=? AND user_id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $id, $user_id);
        $stmt->execute();
        return $stmt->affected_rows;
    }

    function searchDestinations($conn, $table, $keyword)
    {
        $sql = "SELECT id,name,district,description FROM $table WHERE name LIKE ? OR district LIKE ? ORDER BY name";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $keyword, $keyword);
        $stmt->execute();
        return $stmt->get_result();
    }

    function closeConn($conn)
    {
        $conn->close();
    }
}

?>
