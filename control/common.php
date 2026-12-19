<?php
if (session_status() == PHP_SESSION_NONE) {
    session_set_cookie_params(array("httponly"=>true,"samesite"=>"Lax","secure"=>!empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"]!="off"));
    session_start();
}
if (empty($_SESSION["csrf"])) {
    $_SESSION["csrf"] = bin2hex(random_bytes(32));
}
// PHP discards the whole form when post_max_size is exceeded.
if (($_SERVER["REQUEST_METHOD"] ?? "") == "POST" && empty($_POST) && empty($_FILES) &&
    !empty($_SERVER["CONTENT_LENGTH"]) && strpos($_SERVER["CONTENT_TYPE"] ?? "", "multipart/form-data") === 0) {
    http_response_code(413);
    exit("The upload is too large for PHP. Go back and choose a smaller image, or increase post_max_size in XAMPP php.ini and restart Apache.");
}
// Reject malformed form fields before trim() or password verification.
foreach ($_POST as $field => $value) {
    if ($field == "preferences" && is_array($value)) {
        foreach ($value as $preference) {
            if (!is_string($preference)) {
                http_response_code(400);
                exit("Invalid form data.");
            }

        }

    } elseif (!is_string($value)) {
        http_response_code(400);
        exit("Invalid form data.");
    }
}

function checkToken()
{
    if (!hash_equals($_SESSION["csrf"], $_POST["csrf"] ?? "")) {
        http_response_code(403);
        exit("Invalid form token. Reload the page and try again.");
    }
}
function districts()
{
    return array("Bagerhat","Bandarban","Barguna","Barishal","Bhola","Bogura","Brahmanbaria","Chandpur","Chapainawabganj","Chattogram","Chuadanga","Comilla","Cox's Bazar","Dhaka","Dinajpur","Faridpur","Feni","Gaibandha","Gazipur","Gopalganj","Habiganj","Jamalpur","Jashore","Jhalokati","Jhenaidah","Joypurhat","Khagrachhari","Khulna","Kishoreganj","Kurigram","Kushtia","Lakshmipur","Lalmonirhat","Madaripur","Magura","Manikganj","Meherpur","Moulvibazar","Munshiganj","Mymensingh","Naogaon","Narail","Narayanganj","Narsingdi","Natore","Netrokona","Nilphamari","Noakhali","Pabna","Panchagarh","Patuakhali","Pirojpur","Rajbari","Rajshahi","Rangamati","Rangpur","Satkhira","Shariatpur","Sherpur","Sirajganj","Sunamganj","Sylhet","Tangail","Thakurgaon");
}
function validDate($date)
{
    $parts = explode("-", $date);
    return preg_match("/^\d{4}-\d{2}-\d{2}$/D", $date) && count($parts)==3 && checkdate((int)$parts[1], (int)$parts[2], (int)$parts[0]);
}
// Database paths are relative to the project. Older rows may contain Homepage/images/ or ../uploads/.
function imageUrl($image)
{
    $prefix = in_array(basename(dirname($_SERVER["SCRIPT_NAME"])), array("business","traveler","tourguide","admin")) ? "../../" : "../";
    $image = str_replace("\\", "/", trim((string)$image));
    $name = basename($image);
    if (!preg_match("/^[a-zA-Z0-9_. -]+\.(jpe?g|png|gif|webp)$/i", $name)) {
        return $prefix . "images/no-photo.png";
    }
    $folders = array("images", "uploads");
    if (strpos($image, "uploads/") !== false) {
        $folders = array("uploads", "images");
    }
    foreach ($folders as $folder) {
        $directory = __DIR__ . "/../" . $folder . "/";
        if (is_file($directory . $name)) {
            return $prefix . $folder . "/" . rawurlencode($name);
        }
        // Recover older filenames whose case or JPG/JPEG extension differs.
        if ($folder == "images") {
            foreach (glob($directory . "*") as $file) {
                if (strtolower(pathinfo($file, PATHINFO_FILENAME)) == strtolower(pathinfo($name, PATHINFO_FILENAME)) &&
                    preg_match("/\.(jpe?g|png|gif|webp)$/i", $file) && is_file($file)) {
                    return $prefix . "images/" . rawurlencode(basename($file));
                }
            }
        }
    }
    return $prefix . "images/no-photo.png";
}

function uploadImage($name, &$message)
{
    if (!isset($_FILES[$name])) return "";
    $file = $_FILES[$name];
    if (!isset($file["error"]) || is_array($file["error"]) || is_array($file["name"]) || is_array($file["tmp_name"])) {
        $message = "Choose one valid image.";
        return "";
    }
    if ($file["error"] == UPLOAD_ERR_NO_FILE) return "";
    if ($file["error"] == UPLOAD_ERR_INI_SIZE || $file["error"] == UPLOAD_ERR_FORM_SIZE || $file["size"] > 8388608) {
        $message = "Image is too large. Choose a photo under 8 MB and check upload_max_filesize in XAMPP.";
        return "";
    }
    if ($file["error"] == UPLOAD_ERR_NO_TMP_DIR || $file["error"] == UPLOAD_ERR_CANT_WRITE) {
        $message = "PHP cannot write the temporary upload. Check the XAMPP upload directory permissions.";
        return "";
    }
    if ($file["error"] != UPLOAD_ERR_OK || !is_uploaded_file($file["tmp_name"])) {
        $message = "Image upload was interrupted. Choose the photo and try again.";
        return "";
    }
    $types = array("image/jpeg"=>"jpg", "image/png"=>"png", "image/webp"=>"webp", "image/gif"=>"gif");
    $info = @getimagesize($file["tmp_name"]);
    if (!$info || !isset($types[$info["mime"]])) {
        $message = "Choose a valid JPG, PNG, GIF or WEBP image.";
        return "";
    }
    if (function_exists("mime_content_type") && mime_content_type($file["tmp_name"]) != $info["mime"]) {
        $message = "The image file does not match its format.";
        return "";
    }
    $directory = __DIR__ . "/../uploads";
    if (!is_dir($directory) && !@mkdir($directory, 0755, true)) {
        $message = "The uploads folder is missing. Extract the full project and check folder permissions.";
        return "";
    }
    // Keep the upload directory protected even if it was recreated.
    if (!is_file($directory . "/.htaccess") && !@file_put_contents($directory . "/.htaccess", "Options -Indexes -ExecCGI\n<FilesMatch \"\\.(php[0-9]*|phtml|phar|cgi|pl|shtml)$\">\nRequire all denied\n</FilesMatch>\n")) {
        $message = "Cannot protect the uploads folder. Restore uploads/.htaccess from the ZIP.";
        return "";
    }
    if (!is_writable($directory)) {
        $message = "The uploads folder is not writable by Apache. Check its permissions.";
        return "";
    }
    $filename = time() . "_" . bin2hex(random_bytes(6)) . "." . $types[$info["mime"]];
    if (!move_uploaded_file($file["tmp_name"], $directory . "/" . $filename)) {
        $message = "Could not save image. Check uploads folder permissions and free disk space.";
        return "";
    }
    return "uploads/" . $filename;
}
?>
