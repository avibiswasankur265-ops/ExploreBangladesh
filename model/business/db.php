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
        $sql = "SELECT id,full_name,role,status,verified FROM $table WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $id);
        $stmt->execute();
        return $stmt->get_result();
    }

    function insertUser($conn, $table, $full_name, $email, $password, $role, $phone, $district)
    {
        $sql = "INSERT INTO $table (full_name,email,password,role,phone,district) VALUES (?,?,?,?,?,?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssss", $full_name, $email, $password, $role, $phone, $district);
        $stmt->execute();
        return $conn->insert_id;
    }

    function insertBusiness($conn, $table, $user_id, $name, $category, $district, $address, $contact_number, $business_email, $description, $facilities, $hours, $image)
    {
        $sql = "INSERT INTO $table (user_id,name,category,district,address,contact_number,business_email,description,facilities,hours,image) VALUES (?,?,?,?,?,?,?,?,?,?,?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssssssssss", $user_id, $name, $category, $district, $address, $contact_number, $business_email, $description, $facilities, $hours, $image);
        $stmt->execute();
        return $conn->insert_id;
    }

    function getBusinesses($conn, $table, $user_id)
    {
        $sql = "SELECT * FROM $table WHERE user_id=? ORDER BY id DESC";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $user_id);
        $stmt->execute();
        return $stmt->get_result();
    }

    function getBusinessByID($conn, $table, $id, $user_id)
    {
        $sql = "SELECT * FROM $table WHERE id=? AND user_id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $id, $user_id);
        $stmt->execute();
        return $stmt->get_result();
    }

    function updateBusinessByID($conn, $table, $id, $user_id, $name, $category, $district, $address, $contact_number, $business_email, $description, $facilities, $hours, $image)
    {
        $sql = "UPDATE $table SET name=?,category=?,district=?,address=?,contact_number=?,business_email=?,description=?,facilities=?,hours=?,image=? WHERE id=? AND user_id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssssssssss", $name, $category, $district, $address, $contact_number, $business_email, $description, $facilities, $hours, $image, $id, $user_id);
        $stmt->execute();
        return $stmt->affected_rows;
    }

    function deleteBusinessByID($conn, $table, $id, $user_id)
    {
        $sql = "DELETE FROM $table WHERE id=? AND user_id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $id, $user_id);
        $stmt->execute();
        return $stmt->affected_rows;
    }

    function insertOffer($conn, $table, $user_id, $business_id, $title, $description, $original_price, $discount, $start_date, $end_date, $status, $discounted_price)
    {
        $sql = "INSERT INTO $table (user_id,business_id,title,description,original_price,discount,start_date,end_date,status,discounted_price) VALUES (?,?,?,?,?,?,?,?,?,?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssssssss", $user_id, $business_id, $title, $description, $original_price, $discount, $start_date, $end_date, $status, $discounted_price);
        $stmt->execute();
        return $conn->insert_id;
    }

    function getOffers($conn, $table, $user_id)
    {
        $sql = "SELECT * FROM $table WHERE user_id=? ORDER BY id DESC";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $user_id);
        $stmt->execute();
        return $stmt->get_result();
    }

    function getOfferByID($conn, $table, $id, $user_id)
    {
        $sql = "SELECT * FROM $table WHERE id=? AND user_id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $id, $user_id);
        $stmt->execute();
        return $stmt->get_result();
    }

    function updateOfferByID($conn, $table, $id, $user_id, $business_id, $title, $description, $original_price, $discount, $start_date, $end_date, $status, $discounted_price)
    {
        $sql = "UPDATE $table SET business_id=?,title=?,description=?,original_price=?,discount=?,start_date=?,end_date=?,status=?,discounted_price=? WHERE id=? AND user_id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssssssssss", $business_id, $title, $description, $original_price, $discount, $start_date, $end_date, $status, $discounted_price, $id, $user_id);
        $stmt->execute();
        return $stmt->affected_rows;
    }

    function deleteOfferByID($conn, $table, $id, $user_id)
    {
        $sql = "DELETE FROM $table WHERE id=? AND user_id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $id, $user_id);
        $stmt->execute();
        return $stmt->affected_rows;
    }

    function searchOffers($conn, $table, $user_id, $keyword)
    {
        $sql = "SELECT id,title,discounted_price,status FROM $table WHERE user_id=? AND title LIKE ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $user_id, $keyword);
        $stmt->execute();
        return $stmt->get_result();
    }

    function updateBusinessDetails($conn, $table, $id, $user_id, $room_types, $night_price, $cuisine, $food_cost, $additional_image)
    {
        $sql = "UPDATE $table SET room_types=?,night_price=?,cuisine=?,food_cost=?,additional_image=? WHERE id=? AND user_id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssssss", $room_types, $night_price, $cuisine, $food_cost, $additional_image, $id, $user_id);
        $stmt->execute();
        return $stmt->affected_rows;
    }

    function closeConn($conn)
    {
        $conn->close();
    }
}

?>
