<?php if (!isset($user) || !isset($_SESSION["csrf"])) { http_response_code(403); exit; } ?>
<aside class="sidebar"><a class="brand" href="../../index.php">Explore<span>Bangladesh</span></a><p class="role-label">Hotel & Restaurant Owner</p>
    <nav><a href="businessdashboard.php" <?php if (basename($_SERVER["SCRIPT_NAME"]) == "businessdashboard.php") echo 'class="active"'; ?>>Dashboard</a><a href="mybusinesses.php" <?php if (basename($_SERVER["SCRIPT_NAME"]) == "mybusinesses.php") echo 'class="active"'; ?>>My Businesses</a><a href="businessoffers.php" <?php if (basename($_SERVER["SCRIPT_NAME"]) == "businessoffers.php") echo 'class="active"'; ?>>Special Offers</a><a href="../../index.php">Homepage</a>
        <form action="../../control/logout_control.php" method="post" novalidate onsubmit="return validateForm(this)"><input type="hidden" name="csrf" value="<?php echo htmlspecialchars((string)$_SESSION["csrf"], ENT_QUOTES, "UTF-8"); ?>"><button class="logout" type="submit">Logout</button>
        </form>
    </nav>
</aside>
