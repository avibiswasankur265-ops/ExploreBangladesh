<?php
// Login Form Server-Side Validation (Requirement 1 of FT Lab Task 1)
$login_id = "";
$category = "";
$errors = [
    'login_id' => '',
    'password' => '',
    'category' => ''
];
$status_message = "";
$is_success = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $login_id = isset($_POST['login_id']) ? trim($_POST['login_id']) : '';
    $password = isset($_POST['password']) ? trim($_POST['password']) : '';
    $category = isset($_POST['category']) ? trim($_POST['category']) : '';

    // 1. Username or email cannot be empty & email must follow valid format if '@' is present
    if (empty($login_id)) {
        $errors['login_id'] = "Username or email is required.";
    } elseif (str_contains($login_id, '@') && !filter_var($login_id, FILTER_VALIDATE_EMAIL)) {
        $errors['login_id'] = "Please enter a valid email address.";
    }

    // 2. Password cannot be empty & must satisfy minimum length (e.g., 6 characters)
    if (empty($password)) {
        $errors['password'] = "Password is required.";
    } elseif (strlen($password) < 6) {
        $errors['password'] = "Password must be at least 6 characters long.";
    }

    // 3. User category must be selected
    $valid_categories = ["Admin", "Customer", "Manager", "Seller"];
    if (empty($category)) {
        $errors['category'] = "Please select a user category.";
    } elseif (!in_array($category, $valid_categories, true)) {
        $errors['category'] = "Invalid user category selected.";
    }

    if (empty($errors['login_id']) && empty($errors['password']) && empty($errors['category'])) {
        $is_success = true;
        $status_message = "Login validation passed successfully for " . htmlspecialchars($category) . "!";
    } else {
        $status_message = "Login failed. Please fix the errors below.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Explore Bangladesh | Login</title>
    <link rel="stylesheet" href="ankstyle.css">
    <link rel="stylesheet" href="admin.css">
</head>
<body>
    <header class="site-header">
        <div class="container">
            <h1 id="main-heading">Explore Bangladesh</h1>
            <p class="tagline">User Login</p>
        </div>
    </header>

    <main class="container form-page">
        <h2>Login</h2>
        <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post" novalidate>
            <fieldset class="form-section">
                <legend>Account Credentials</legend>
                <div class="form-grid">
                    <div class="form-field">
                        <label for="login-id">Username or Email:</label>
                        <input type="text" id="login-id" name="login_id" value="<?php echo htmlspecialchars($login_id); ?>">
                        <p class="validation-message"><?php echo htmlspecialchars($errors['login_id']); ?></p>
                    </div>

                    <div class="form-field">
                        <label for="password">Password:</label>
                        <input type="password" id="password" name="password">
                        <p class="validation-message"><?php echo htmlspecialchars($errors['password']); ?></p>
                    </div>

                    <div class="form-field">
                        <label for="category">User Category:</label>
                        <select id="category" name="category">
                            <option value="">Select Category</option>
                            <option value="Admin" <?php echo ($category === "Admin") ? "selected" : ""; ?>>Admin</option>
                            <option value="Customer" <?php echo ($category === "Customer") ? "selected" : ""; ?>>Customer</option>
                            <option value="Manager" <?php echo ($category === "Manager") ? "selected" : ""; ?>>Manager</option>
                            <option value="Seller" <?php echo ($category === "Seller") ? "selected" : ""; ?>>Seller</option>
                        </select>
                        <p class="validation-message"><?php echo htmlspecialchars($errors['category']); ?></p>
                    </div>
                </div>
            </fieldset>

            <p class="<?php echo $is_success ? 'success-message' : 'validation-message'; ?>"><?php echo htmlspecialchars($status_message); ?></p>

            <div class="form-actions">
                <input class="button" type="submit" value="Login">
                <input class="button reset-button" type="reset" value="Reset">
            </div>
        </form>

        <div class="page-links">
            <a href="admin-access-request.php">Admin Access Request</a>
        </div>
    </main>
</body>
</html>
