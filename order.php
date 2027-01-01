
<?php

session_start();

include 'db.php';

if (!isset($_SESSION['user_id'])) {
    die("User is not logged in.");
}

$user_id = $_SESSION['user_id'];

if (!isset($_POST['cart'])) {
    die("Cart data not received.");
}

$cart = json_decode($_POST['cart'], true);

if (empty($cart)) {
    die("Cart is empty.");
}

$total_amount = 0;

foreach ($cart as $item) {
    $total_amount += $item['price'] * $item['quantity'];
}

$sql = "INSERT INTO orders
        (user_id, order_date, total_amount, status)
        VALUES
        ('$user_id', NOW(), '$total_amount', 'Pending')";

$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Order Error: " . mysqli_error($conn));
}

$order_id = mysqli_insert_id($conn);

foreach ($cart as $item) {

    $food_name = mysqli_real_escape_string($conn, $item['name']);
    $quantity = $item['quantity'];
    $price = $item['price'];
    $subtotal = $price * $quantity;

    $food_query = "SELECT food_id
                   FROM food_items
                   WHERE food_name='$food_name'
                   LIMIT 1";

    $food_result = mysqli_query($conn, $food_query);

    if (!$food_result) {
        die("Food Error: " . mysqli_error($conn));
    }

    if (mysqli_num_rows($food_result) > 0) {

        $food = mysqli_fetch_assoc($food_result);
        $food_id = $food['food_id'];

        $item_query = "INSERT INTO order_items
                       (order_id, food_id, quantity, subtotal)
                       VALUES
                       ('$order_id', '$food_id', '$quantity', '$subtotal')";

        if (!mysqli_query($conn, $item_query)) {
            die("Order Item Error: " . mysqli_error($conn));
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Order Successful | Foodie</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>

* {
    box-sizing: border-box;
}

body {
    margin: 0;
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 20px;
    font-family: 'Poppins', sans-serif;
    background: #FADADD;
}

.success-container {
    width: 100%;
    max-width: 480px;
    background: #FFF1F5;
    padding: 40px 30px;
    border-radius: 16px;
    text-align: center;
    box-shadow: 0 8px 30px rgba(180, 100, 130, 0.12);
}

.success-icon {
    width: 75px;
    height: 75px;
    margin: 0 auto 20px;
    background: #DDF5E5;
    color: #24834A;
    border-radius: 50%;
    display: flex;
    justify-content: center;
    align-items: center;
    font-size: 42px;
    font-weight: bold;
}

h1 {
    color: #B94E72;
    font-size: 23px;
    margin-bottom: 12px;
}

p {
    color: #777;
    font-size: 14px;
    line-height: 1.8;
    margin: 0;
}

.back-btn {
    display: inline-block;
    margin-top: 22px;
    padding: 11px 25px;
    background: #f393a3;
    color: white;
    text-decoration: none;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 500;
    transition: 0.3s;
}

.back-btn:hover {
    background: #d85d83;
}

@media (max-width: 480px) {

    .success-container {
        padding: 30px 20px;
    }

    h1 {
        font-size: 20px;
    }

}

</style>

</head>

<body>

<div class="success-container">

    <div class="success-icon">
        ✓
    </div>

    <h1>Order Placed Successfully!</h1>

    <p>
        Thank you for ordering with Foodie.
        Your order has been received successfully.
    </p>

    <a href="CSS/menu.html" class="back-btn">
        Back to Menu
    </a>

</div>

</body>
</html>
