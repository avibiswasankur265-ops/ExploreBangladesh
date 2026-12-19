<?php include "../../control/business/businessoffers_control.php"; ?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1"><title>Special Offers | Explore Bangladesh</title>
        <link rel="stylesheet" href="../../css/business.css">
    </head>
    <body class="business-dashboard">
        <div class="layout">
            <?php include "businessnav.php"; ?>
            <main class="workspace">
                <header class="dash-head">
                    <div><p class="eyebrow">EXPLORE BANGLADESH / Hotel & Restaurant Owner</p>
                        <h1>Special Offers</h1>
                    </div><span class="account"><?php echo htmlspecialchars((string)$user["full_name"], ENT_QUOTES, "UTF-8"); ?></span>
                </header>
                <?php if (!empty($message)) { ?><p class="notice"><?php echo htmlspecialchars((string)$message, ENT_QUOTES, "UTF-8"); ?></p><?php } ?>
                <section class="panel">
                    <h2>Live search</h2><input id="keyword" placeholder="Search by title" onkeyup="searchOffers()">
                    <div id="search-result" aria-live="polite">
                    </div>
                </section>
                <section class="panel">
                    <h2><?php echo $edit ? "Edit record" : "Add new record"; ?></h2>
                    <form method="post" action="" enctype="multipart/form-data" class="form-grid" novalidate onsubmit="return validateForm(this)"><input type="hidden" name="csrf" value="<?php echo htmlspecialchars((string)$_SESSION["csrf"], ENT_QUOTES, "UTF-8"); ?>"><input type="hidden" name="id" value="<?php echo htmlspecialchars((string)($row["id"] ?? ""), ENT_QUOTES, "UTF-8"); ?>">
                        <label>Business <select name="business_id" data-required="yes" onchange="return validateField(this)"><option value="">Choose</option><?php foreach ($businessOptions as $option) { ?><option value="<?php echo htmlspecialchars((string)$option["id"], ENT_QUOTES, "UTF-8"); ?>" <?php if (($row["business_id"] ?? "") == $option["id"]) echo "selected"; ?>><?php echo htmlspecialchars((string)$option["name"], ENT_QUOTES, "UTF-8"); ?></option><?php } ?></select><span class="field-error"><?php echo $businessIdError; ?></span>
                        </label>
                        <label>Offer title <input type="text" data-maxlength="255" name="title" value="<?php echo htmlspecialchars((string)($row["title"] ?? ""), ENT_QUOTES, "UTF-8"); ?>" data-required="yes" onkeyup="return validateField(this)"><span class="field-error"><?php echo $titleError; ?></span>
                        </label>
                        <label>Description <textarea name="description" data-required="yes" onkeyup="return validateField(this)"><?php echo htmlspecialchars((string)($row["description"] ?? ""), ENT_QUOTES, "UTF-8"); ?></textarea><span class="field-error"><?php echo $descriptionError; ?></span>
                        </label>
                        <label>Original price (BDT) <input type="text" data-number="yes" inputmode="decimal" data-min="0" data-max="999999999" data-step="0.01" name="original_price" value="<?php echo htmlspecialchars((string)($row["original_price"] ?? ""), ENT_QUOTES, "UTF-8"); ?>" data-required="yes" onkeyup="return validateField(this)"><span class="field-error"><?php echo $originalPriceError; ?></span>
                        </label>
                        <label>Discount percent <input type="text" data-number="yes" inputmode="decimal" data-min="0" data-max="100" data-step="0.01" name="discount" value="<?php echo htmlspecialchars((string)($row["discount"] ?? ""), ENT_QUOTES, "UTF-8"); ?>" data-required="yes" onkeyup="return validateField(this)"><span class="field-error"><?php echo $discountError; ?></span>
                        </label>
                        <label>Start date <input type="date" name="start_date" value="<?php echo htmlspecialchars((string)($row["start_date"] ?? ""), ENT_QUOTES, "UTF-8"); ?>" data-required="yes" onchange="return validateField(this)"><span class="field-error"><?php echo $startDateError; ?></span>
                        </label>
                        <label>Expiration date <input type="date" name="end_date" value="<?php echo htmlspecialchars((string)($row["end_date"] ?? ""), ENT_QUOTES, "UTF-8"); ?>" data-required="yes" onchange="return validateField(this)"><span class="field-error"><?php echo $endDateError; ?></span>
                        </label>
                        <label>Status <select name="status" data-required="yes" onchange="return validateField(this)"><option value="">Choose</option><?php foreach (array("Active","Inactive") as $option) { ?><option <?php if (($row["status"] ?? "") == $option) echo "selected"; ?>><?php echo htmlspecialchars((string)$option, ENT_QUOTES, "UTF-8"); ?></option><?php } ?></select><span class="field-error"><?php echo $statusError; ?></span>
                        </label>
                        <label>Discounted price (calculated)<output id="discounted-price">0.00 BDT</output>
                        </label>
                        <div class="form-actions"><input type="submit" name="<?php echo $edit ? 'update' : 'submit'; ?>" value="<?php echo $edit ? 'Save changes' : 'Add record'; ?>"> <?php if ($edit) { ?><a class="button secondary" href="businessoffers.php">Cancel</a>
                            <?php } ?>
                        </div>
                    </form>
                </section>
                <section class="panel">
                    <h2>Saved records</h2><?php if ($result->num_rows == 0) { ?><p class="muted">No records yet.</p>
                    <?php } ?>
                    <div class="records">
                        <?php while ($row = $result->fetch_assoc()) { ?><article class="record">
                            <p><strong>Business:</strong> <?php foreach ($businessOptions as $option) { if ($option["id"] == $row["business_id"]) echo htmlspecialchars($option["name"], ENT_QUOTES, "UTF-8"); } ?></p>
                            <p><strong>Offer title:</strong> <?php echo htmlspecialchars((string)$row["title"], ENT_QUOTES, "UTF-8"); ?></p>
                            <p><strong>Description:</strong> <?php echo htmlspecialchars((string)$row["description"], ENT_QUOTES, "UTF-8"); ?></p>
                            <p><strong>Original price (BDT):</strong> <?php echo htmlspecialchars((string)$row["original_price"], ENT_QUOTES, "UTF-8"); ?></p>
                            <p><strong>Discount percent:</strong> <?php echo htmlspecialchars((string)$row["discount"], ENT_QUOTES, "UTF-8"); ?></p>
                            <p><strong>Start date:</strong> <?php echo htmlspecialchars((string)$row["start_date"], ENT_QUOTES, "UTF-8"); ?></p>
                            <p><strong>Expiration date:</strong> <?php echo htmlspecialchars((string)$row["end_date"], ENT_QUOTES, "UTF-8"); ?></p>
                            <p><strong>Status:</strong> <?php echo htmlspecialchars((string)$row["status"], ENT_QUOTES, "UTF-8"); ?></p>
                            <p><strong>Discounted price:</strong> <?php echo htmlspecialchars((string)$row["discounted_price"], ENT_QUOTES, "UTF-8"); ?> BDT</p>
                            <div class="actions"><a class="button edit" href="?edit=<?php echo $row["id"]; ?>">Edit</a>
                                <form method="post" action="" onsubmit="return confirm('Delete this record?')" novalidate><input type="hidden" name="csrf" value="<?php echo htmlspecialchars((string)$_SESSION["csrf"], ENT_QUOTES, "UTF-8"); ?>"><input type="hidden" name="id" value="<?php echo $row["id"]; ?>"><button class="danger" name="delete" type="submit">Delete</button>
                                </form>
                            </div>
                        </article>
                        <?php } ?>
                    </div>
                </section>
            </main>
        </div>
        <script src="../../js/business.js">
        </script>
        <script src="../../js/form-validation.js"></script>
</body>
</html>
