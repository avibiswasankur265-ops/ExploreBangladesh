<?php include "../../control/admin/adminrequests_control.php"; ?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1"><title>Admin Access Requests | Explore Bangladesh</title>
        <link rel="stylesheet" href="../../css/admin.css">
    </head>
    <body class="admin-dashboard">
        <div class="layout">
            <?php include "adminnav.php"; ?>
            <main class="workspace">
                <header class="dash-head">
                    <div><p class="eyebrow">EXPLORE BANGLADESH / Administrator</p>
                        <h1>Admin Access Requests</h1>
                    </div><span class="account"><?php echo htmlspecialchars((string)$user["full_name"], ENT_QUOTES, "UTF-8"); ?></span>
                </header>
                <?php if (!empty($message)) { ?><p class="notice"><?php echo htmlspecialchars((string)$message, ENT_QUOTES, "UTF-8"); ?></p><?php } ?>
                <section class="panel">
                    <h2>Administrator applications</h2>
                    <?php if ($result->num_rows==0) echo '<p>No requests yet.</p>'; ?>
                    <div class="records">
                        <?php while ($row=$result->fetch_assoc()) { ?>
                        <article class="record">
                            <h3><?php echo htmlspecialchars((string)$row["full_name"], ENT_QUOTES, "UTF-8"); ?></h3><?php foreach(array("email","phone","organization","designation","employee_id","requested_role","reason","specialization","introduction","status") as $field) { ?><p><strong><?php echo htmlspecialchars((string)(ucwords(str_replace("_"," ",$field))), ENT_QUOTES, "UTF-8"); ?>:</strong> <?php echo htmlspecialchars((string)($row[$field]), ENT_QUOTES, "UTF-8"); ?></p><?php } ?><?php if ($row["status"]=="Pending") { ?><form action="" method="post" novalidate onsubmit="return validateForm(this)"><input type="hidden" name="csrf" value="<?php echo htmlspecialchars((string)$_SESSION["csrf"], ENT_QUOTES, "UTF-8"); ?>"><input type="hidden" name="id" value="<?php echo $row["id"]; ?>"><button name="decision" value="Approved">Approve</button> <button class="danger" name="decision" value="Rejected">Reject</button>
                            </form>
                            <?php } ?>
                        </article>
                        <?php } ?>
                    </div>
                </section>
            </main>
        </div>
        <script src="../../js/admin.js">
        </script>
        <script src="../../js/form-validation.js"></script>
</body>
</html>
