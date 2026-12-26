
<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

require_once "../db.php";

// Find database columns safely
function getColumns($conn, $table)
{
    $columns = [];
    $result = mysqli_query($conn, "SHOW COLUMNS FROM `$table`");

    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $columns[] = $row['Field'];
        }
    }

    return $columns;
}

function findCol($columns, $options)
{
    foreach ($options as $option) {
        if (in_array($option, $columns, true)) {
            return $option;
        }
    }

    return null;
}

function e($value)
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

$oc = getColumns($conn, "orders");
$uc = getColumns($conn, "users");
$ic = getColumns($conn, "order_items");
$fc = getColumns($conn, "food_items");

$orderId = findCol($oc, ['order_id', 'id']);
$orderUser = findCol($oc, ['user_id']);
$orderTotal = findCol($oc, ['total_amount', 'grand_total', 'total']);
$orderDate = findCol($oc, ['created_at', 'order_date', 'date']);
$orderStatus = findCol($oc, ['status']);

$userId = findCol($uc, ['user_id', 'id']);
$userName = findCol($uc, ['full_name', 'username', 'name']);
$userEmail = findCol($uc, ['email']);
$userPhone = findCol($uc, ['phone', 'phone_number']);

$itemOrder = findCol($ic, ['order_id']);
$itemFood = findCol($ic, ['food_id']);
$itemQty = findCol($ic, ['quantity', 'count']);
$itemSubtotal = findCol($ic, ['subtotal', 'total_price']);

$foodId = findCol($fc, ['food_id', 'id']);
$foodName = findCol($fc, ['food_name', 'name']);
$foodPrice = findCol($fc, ['price']);

$allowedStatuses = [
    "Pending",
    "Confirmed",
    "Preparing",
    "Delivered",
    "Cancelled"
];

$success = "";
$error = "";

// Update order status in the same file
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (!$orderId || !$orderStatus) {
        $error = "Order ID or status column was not found.";
    } else {
        $postedOrderId = isset($_POST['order_id'])
            ? (int)$_POST['order_id']
            : 0;

        $newStatus = $_POST['status'] ?? '';

        if (
            $postedOrderId <= 0 ||
            !in_array($newStatus, $allowedStatuses, true)
        ) {
            $error = "Invalid order ID or status.";
        } else {
            $stmt = mysqli_prepare(
                $conn,
                "UPDATE orders SET `$orderStatus` = ? WHERE `$orderId` = ?"
            );

            if ($stmt) {
                mysqli_stmt_bind_param(
                    $stmt,
                    "si",
                    $newStatus,
                    $postedOrderId
                );

                if (mysqli_stmt_execute($stmt)) {
                    mysqli_stmt_close($stmt);
                    header("Location: orders.php?updated=1");
                    exit();
                } else {
                    $error = "Could not update order status.";
                }

                mysqli_stmt_close($stmt);
            } else {
                $error = "Database query failed.";
            }
        }
    }
}

if (isset($_GET['updated'])) {
    $success = "Order status updated successfully!";
}

$orders = [];

// Check required database columns
if (
    !$orderId || !$orderUser || !$userId ||
    !$itemOrder || !$itemFood || !$foodId || !$foodName ||
    !$orderStatus
) {
    $error = "Required database columns were not found. Please check your database tables.";
} else {

    $nameSQL = $userName
        ? "u.`$userName`"
        : "CONCAT('Customer #', u.`$userId`)";

    $emailSQL = $userEmail ? "u.`$userEmail`" : "''";
    $phoneSQL = $userPhone ? "u.`$userPhone`" : "''";
    $totalSQL = $orderTotal ? "o.`$orderTotal`" : "NULL";
    $dateSQL = $orderDate ? "o.`$orderDate`" : "NULL";

    $sql = "
        SELECT
            o.`$orderId` AS order_id,
            $nameSQL AS customer_name,
            $emailSQL AS customer_email,
            $phoneSQL AS customer_phone,
            $totalSQL AS order_total,
            $dateSQL AS order_date,
            o.`$orderStatus` AS order_status
        FROM orders o
        LEFT JOIN users u
            ON o.`$orderUser` = u.`$userId`
        ORDER BY o.`$orderId` DESC
    ";

    $result = mysqli_query($conn, $sql);

    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $orders[] = $row;
        }
    } else {
        $error = "Could not load orders: " . mysqli_error($conn);
    }
}

// Get food items for each order
function loadItems(
    $conn,
    $orderNumber,
    $itemOrder,
    $itemFood,
    $itemQty,
    $itemSubtotal,
    $foodId,
    $foodName,
    $foodPrice
) {
    $qtySQL = $itemQty ? "oi.`$itemQty`" : "1";

    $priceSQL = $foodPrice
        ? "f.`$foodPrice`"
        : "NULL";

    $subtotalSQL = $itemSubtotal
        ? "oi.`$itemSubtotal`"
        : ($foodPrice
            ? "f.`$foodPrice` * $qtySQL"
            : "0");

    $sql = "
        SELECT
            f.`$foodName` AS food_name,
            $qtySQL AS quantity,
            $priceSQL AS unit_price,
            $subtotalSQL AS subtotal
        FROM order_items oi
        LEFT JOIN food_items f
            ON oi.`$itemFood` = f.`$foodId`
        WHERE oi.`$itemOrder` = ?
    ";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        return [];
    }

    mysqli_stmt_bind_param($stmt, "i", $orderNumber);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $items = [];

    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $items[] = $row;
        }
    }

    mysqli_stmt_close($stmt);

    return $items;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Orders | Foodie Admin</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #FADADD;
            color: #444;
            padding: 30px;
        }

        .container {
            max-width: 1200px;
            margin: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 25px;
        }

        h1 {
            color: #d94f78;
            font-size: 30px;
        }

        .subtitle {
            color: #777;
            margin-top: 8px;
        }

        .btn {
            display: inline-block;
            padding: 10px 16px;
            border-radius: 7px;
            text-decoration: none;
            font-size: 14px;
        }

        .back-btn {
            background: #f393a3;
            color: white;
        }

        .summary {
            background: white;
            padding: 22px;
            border-radius: 12px;
            box-shadow: 0 4px 18px rgba(200, 100, 130, 0.10);
            margin-bottom: 22px;
        }

        .summary h2 {
            font-size: 15px;
            color: #777;
            margin-bottom: 8px;
        }

        .summary p {
            font-size: 28px;
            font-weight: bold;
            color: #d94f78;
        }

        .order-card {
            background: white;
            border-radius: 12px;
            padding: 22px;
            margin-bottom: 22px;
            box-shadow: 0 4px 18px rgba(200, 100, 130, 0.10);
        }

        .order-header {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            border-bottom: 1px solid #f3dce4;
            padding-bottom: 15px;
            margin-bottom: 17px;
        }

        .order-header h2 {
            color: #d94f78;
            font-size: 20px;
            margin-bottom: 7px;
        }

        .order-date {
            color: #888;
            font-size: 13px;
        }

        .total {
            color: #c83e6a;
            font-size: 20px;
            font-weight: bold;
        }

        .customer {
            background: #fff7fa;
            border-radius: 9px;
            padding: 15px;
            margin-bottom: 18px;
            line-height: 1.8;
            overflow-wrap: anywhere;
        }

        .customer strong {
            color: #8e3854;
        }

        .status-box {
            background: #fff7fa;
            padding: 15px;
            border-radius: 9px;
            margin-bottom: 20px;
        }

        .status-box label {
            display: block;
            color: #8e3854;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .status-box select {
            padding: 10px;
            border: 1px solid #e8b9c8;
            border-radius: 6px;
            background: white;
            margin-right: 8px;
            margin-bottom: 8px;
            font-size: 14px;
        }

        .update-btn {
            padding: 10px 16px;
            border: none;
            border-radius: 6px;
            background: #d94f78;
            color: white;
            cursor: pointer;
            font-size: 14px;
        }

        .update-btn:hover {
            background: #c83e6a;
        }

        .items-title {
            color: #8e3854;
            font-size: 16px;
            margin-bottom: 10px;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 450px;
        }

        th {
            background: #fbe0e8;
            color: #8e3854;
            text-align: left;
            padding: 12px;
            font-size: 13px;
        }

        td {
            padding: 12px;
            border-bottom: 1px solid #f2e5e9;
            font-size: 14px;
        }

        .empty {
            background: white;
            padding: 35px;
            text-align: center;
            border-radius: 12px;
            color: #888;
        }

        .error {
            background: #ffe6e6;
            color: #a12626;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            overflow-wrap: anywhere;
        }

        .success {
            background: #e5f7e9;
            color: #26743a;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        @media (max-width: 600px) {
            body {
                padding: 15px;
            }

            h1 {
                font-size: 24px;
            }

            .order-card {
                padding: 15px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <div>
            <h1>Manage Orders</h1>
            <p class="subtitle">
                View customer orders and their food details.
            </p>
        </div>

        <a href="dashboard.php" class="btn back-btn">
            Back to Dashboard
        </a>
    </div>

    <?php if ($success !== ''): ?>
        <div class="success">
            <?= e($success) ?>
        </div>
    <?php endif; ?>

    <?php if ($error !== ''): ?>

        <div class="error">
            <?= e($error) ?>
        </div>

    <?php else: ?>

        <div class="summary">
            <h2>Total Orders</h2>
            <p><?= count($orders) ?></p>
        </div>

        <?php if (count($orders) > 0): ?>

            <?php foreach ($orders as $order): ?>

                <div class="order-card">

                    <div class="order-header">
                        <div>
                            <h2>
                                Order #<?= (int)$order['order_id'] ?>
                            </h2>

                            <p class="order-date">
                                Order Date:
                                <?= e($order['order_date'] ?: 'Not available') ?>
                            </p>
                        </div>

                        <div class="total">
                            <?php if ($order['order_total'] !== null): ?>
                                Rs. <?= number_format(
                                    (float)$order['order_total'],
                                    2
                                ) ?>
                            <?php else: ?>
                                Total unavailable
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="customer">
                        <strong>Customer:</strong>
                        <?= e($order['customer_name']) ?><br>

                        <strong>Email:</strong>
                        <?= e($order['customer_email'] ?: 'Not available') ?><br>

                        <strong>Phone:</strong>
                        <?= e($order['customer_phone'] ?: 'Not available') ?>
                    </div>

                    <div class="status-box">
                        <form action="orders.php" method="POST">

                            <input
                                type="hidden"
                                name="order_id"
                                value="<?= (int)$order['order_id'] ?>"
                            >

                            <label>Order Status:</label>

                            <select name="status" required>
                                <?php foreach ($allowedStatuses as $status): ?>
                                    <option
                                        value="<?= e($status) ?>"
                                        <?= ($order['order_status'] === $status) ? 'selected' : '' ?>
                                    >
                                        <?= e($status) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>

                            <button type="submit" class="update-btn">
                                Update Status
                            </button>

                        </form>
                    </div>

                    <h3 class="items-title">Ordered Food Items</h3>

                    <?php
                    $items = loadItems(
                        $conn,
                        (int)$order['order_id'],
                        $itemOrder,
                        $itemFood,
                        $itemQty,
                        $itemSubtotal,
                        $foodId,
                        $foodName,
                        $foodPrice
                    );
                    ?>

                    <?php if (count($items) > 0): ?>

                        <div class="table-wrapper">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Food Name</th>
                                        <th>Price</th>
                                        <th>Quantity</th>
                                        <th>Subtotal</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <?php foreach ($items as $item): ?>
                                        <tr>
                                            <td>
                                                <?= e($item['food_name'] ?: 'Food item unavailable') ?>
                                            </td>

                                            <td>
                                                <?php if ($item['unit_price'] !== null): ?>
                                                    Rs. <?= number_format(
                                                        (float)$item['unit_price'],
                                                        2
                                                    ) ?>
                                                <?php else: ?>
                                                    -
                                                <?php endif; ?>
                                            </td>

                                            <td>
                                                <?= (int)$item['quantity'] ?>
                                            </td>

                                            <td>
                                                Rs. <?= number_format(
                                                    (float)$item['subtotal'],
                                                    2
                                                ) ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>

                    <?php else: ?>

                        <p class="empty">
                            No food items were found for this order.
                        </p>

                    <?php endif; ?>

                </div>

            <?php endforeach; ?>

        <?php else: ?>

            <div class="empty">
                <h2>No Orders Yet</h2>
                <p>Customer orders will appear here after they place an order.</p>
            </div>

        <?php endif; ?>

    <?php endif; ?>

</div>

</body>
</html>
