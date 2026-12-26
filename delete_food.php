
<?php
session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit();
}

require_once "../db.php";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    header("Location: manage_food.php");
    exit();
}

// Check whether this food is used in previous orders.
$check = $conn->prepare(
    "SELECT COUNT(*) AS total
     FROM order_items WHERE food_id = ?"
);
$check->bind_param("i", $id);
$check->execute();
$used = $check->get_result()->fetch_assoc()["total"];
$check->close();

if ($used > 0) {
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Cannot Delete Food</title>
        <style>
            body {
                font-family: Arial, sans-serif;
                background: #FADADD ;
                text-align: center;
                padding: 60px 15px;
                color: #444;
            }
            .card {
                max-width: 450px;
                margin: auto;
                padding: 30px;
                background: white;
                border-radius: 15px;
            }
            a {
                display: inline-block;
                margin-top: 15px;
                padding: 10px 18px;
                background: #f393a3;
                color: white;
                text-decoration: none;
                border-radius: 8px;
            }
        </style>
    </head>
    <body>
        <div class="card">
            <h2>Food Cannot Be Deleted</h2>
            <p>This food is linked to previous orders, so it cannot be deleted.</p>
            <a href="manage_food.php">Back to Manage Food</a>
        </div>
    </body>
    </html>
    <?php
    exit();
}

$delete = $conn->prepare(
    "DELETE FROM food_items WHERE food_id = ?"
);
$delete->bind_param("i", $id);

if ($delete->execute()) {
    $delete->close();
    header("Location: manage_food.php?deleted=1");
    exit();
}

$delete->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Delete Error</title>
</head>
<body style="font-family:Arial;background:#FFF5F8;padding:30px;">
    <h3>Could not delete this food item.</h3>
    <p>It may be linked to another database record.</p>
    <a href="manage_food.php">Back to Manage Food</a>
</body>
</html>
