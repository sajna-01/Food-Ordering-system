
<?php
session_start();

include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT order_id, order_date, total_amount, status
        FROM orders
        WHERE user_id = ?
        ORDER BY order_id DESC";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function getMessage($status) {
    switch ($status) {
        case 'Confirmed':
            return 'Good news! Your order has been confirmed successfully by Foodie.';
        case 'Preparing':
            return 'Your order is now being prepared. Thank you for your patience!';
        case 'Delivered':
            return 'Your order has been delivered. Thank you for choosing Foodie!';
        case 'Cancelled':
            return 'Your order has been cancelled.';
        default:
            return 'Your order has been received and is waiting for confirmation.';
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>My Orders | Foodie</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>

* {
    box-sizing: border-box;
}

body {
    margin: 0;
    padding: 30px;
    font-family: 'Poppins', sans-serif;
    background: #FADADD;
    color: #444;
}

.container {
    max-width: 900px;
    margin: auto;
}

h1 {
    color: #d85d83;
    margin-bottom: 8px;
}

.subtitle {
    color: #888;
    font-size: 14px;
    margin-bottom: 25px;
}

.order-card {
    background: white;
    padding: 25px;
    border-radius: 14px;
    margin-bottom: 22px;
    box-shadow: 0 5px 20px rgba(180, 100, 130, 0.08);
}

.order-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
    border-bottom: 1px solid #f4e5eb;
    padding-bottom: 15px;
}

.order-header h2 {
    color: #b94e72;
    font-size: 19px;
}

.status {
    display: inline-block;
    padding: 7px 14px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
}

.Pending {
    background: #fff2d6;
    color: #9b6b00;
}

.Confirmed {
    background: #e2f5e7;
    color: #278044;
}

.Preparing {
    background: #e5efff;
    color: #3268a8;
}

.Delivered {
    background: #dff5ed;
    color: #21845d;
}

.Cancelled {
    background: #ffe5e5;
    color: #c03939;
}

.message {
    margin-top: 18px;
    padding: 18px;
    background: #FFF1F5;
    border-radius: 10px;
    line-height: 1.7;
    font-size: 13px;
    color: #795665;
}

.message h3 {
    color: #b94e72;
    margin: 0 0 7px;
    font-size: 16px;
}

.order-details {
    margin-top: 18px;
    font-size: 13px;
    line-height: 2;
}

.total {
    color: #c83e6a;
    font-weight: 600;
}

.empty {
    background: white;
    padding: 35px;
    text-align: center;
    border-radius: 12px;
    color: #888;
}

.back-btn {
    display: inline-block;
    margin-bottom: 20px;
    padding: 10px 18px;
    background: #f393a3;
    color: white;
    text-decoration: none;
    border-radius: 8px;
    font-size: 13px;
}

.back-btn:hover {
    background: #d85d83;
}

</style>
</head>

<body>

<div class="container">

    <a href="CSS/menu.html" class="back-btn">
        ← Back to Menu
    </a>

    <h1>My Orders</h1>

    <p class="subtitle">
        View your orders and check their latest status.
    </p>

    <?php if (mysqli_num_rows($result) > 0): ?>

        <?php while ($order = mysqli_fetch_assoc($result)): ?>

            <?php
            $status = $order['status'];

            $safeStatus = in_array(
                $status,
                ['Pending', 'Confirmed', 'Preparing', 'Delivered', 'Cancelled'],
                true
            ) ? $status : 'Pending';

            $item_sql = "
                SELECT f.food_name, oi.quantity, oi.subtotal
                FROM order_items oi
                JOIN food_items f ON oi.food_id = f.food_id
                WHERE oi.order_id = ?
            ";

            $item_stmt = mysqli_prepare($conn, $item_sql);
            mysqli_stmt_bind_param(
                $item_stmt,
                "i",
                $order['order_id']
            );
            mysqli_stmt_execute($item_stmt);

            $items = mysqli_stmt_get_result($item_stmt);
            ?>

            <div class="order-card">

                <div class="order-header">

                    <div>
                        <h2>
                            Order #<?= (int)$order['order_id'] ?>
                        </h2>

                        <small>
                            <?= e($order['order_date']) ?>
                        </small>
                    </div>

                    <span class="status <?= e($safeStatus) ?>">
                        <?= e($safeStatus) ?>
                    </span>

                </div>

                <div class="message">

                    <h3>
                        <?php
                        if ($safeStatus === 'Confirmed') {
                            echo 'Order Confirmed Successfully!';
                        } elseif ($safeStatus === 'Preparing') {
                            echo 'Your Order is Being Prepared!';
                        } elseif ($safeStatus === 'Delivered') {
                            echo 'Order Delivered Successfully!';
                        } elseif ($safeStatus === 'Cancelled') {
                            echo 'Order Cancelled';
                        } else {
                            echo 'Order Received Successfully!';
                        }
                        ?>
                    </h3>

                    <?= e(getMessage($safeStatus)) ?>

                </div>

                <div class="order-details">

                    <strong>Ordered Food Items:</strong>

                    <?php if (mysqli_num_rows($items) > 0): ?>

                        <?php while ($item = mysqli_fetch_assoc($items)): ?>

                            <div>
                                <?= e($item['food_name']) ?>
                                × <?= (int)$item['quantity'] ?>
                                — Rs. <?= number_format(
                                    (float)$item['subtotal'],
                                    2
                                ) ?>
                            </div>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <div>No food items found.</div>

                    <?php endif; ?>

                    <div class="total">
                        Total Amount: Rs.
                        <?= number_format(
                            (float)$order['total_amount'],
                            2
                        ) ?>
                    </div>

                </div>

            </div>

            <?php mysqli_stmt_close($item_stmt); ?>

        <?php endwhile; ?>

    <?php else: ?>

        <div class="empty">
            <h3>No Orders Yet</h3>
            <p>Your orders will appear here after placing an order.</p>
        </div>

    <?php endif; ?>

</div>

</body>
</html>
