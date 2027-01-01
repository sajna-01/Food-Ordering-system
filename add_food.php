
<?php
session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit;
}

require_once "../db.php";

$message = "";
$messageType = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $food_name = trim($_POST["food_name"] ?? "");
    $category_id = (int)($_POST["category_id"] ?? 0);
    $price = (float)($_POST["price"] ?? 0);
    $image = trim($_POST["image"] ?? "");
    $description = trim($_POST["description"] ?? "");

    if ($food_name === "" || $category_id <= 0 || $price <= 0) {
        $message = "Please enter valid food details.";
        $messageType = "error";
    } else {
        $stmt = $conn->prepare(
            "INSERT INTO food_items
            (category_id, food_name, price, image, description)
            VALUES (?, ?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "isdss",
            $category_id,
            $food_name,
            $price,
            $image,
            $description
        );

        if ($stmt->execute()) {
            $message = "Food item added successfully!";
            $messageType = "success";
        } else {
            $message = "Unable to add food. Please check the details.";
            $messageType = "error";
        }

        $stmt->close();
    }
}

$categories = $conn->query(
    "SELECT category_id, category_name
     FROM categories
     ORDER BY category_id"
);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Add Food | Foodie Admin</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Poppins', sans-serif;
    background: #FADADD;
    color: #444;
    min-height: 100vh;
    padding: 35px 16px;
}

.container {
    width: 90%;
    max-width: 600px;
    margin: auto;
}

.back {
    display: inline-block;
    color: #c63f70;
    text-decoration: none;
    margin-bottom: 20px;
    font-size: 14px;
}

.form-card {
    background: white;
    padding: 35px;
    border-radius: 20px;
    box-shadow: 0 8px 28px rgba(100, 50, 70, 0.08);
}

h1 {
    color: #d94f7d;
    font-size: 28px;
    margin-bottom: 8px;
}

.subtitle {
    color: #8b7d86;
    font-size: 14px;
    margin-bottom: 25px;
}

label {
    display: block;
    font-size: 14px;
    font-weight: 500;
    margin: 17px 0 7px;
}

input, select, textarea {
    width: 100%;
    padding: 12px 14px;
    border: 1px solid #eadce2;
    border-radius: 9px;
    font-family: inherit;
    font-size: 14px;
    outline: none;
    background: #fffdfd;
}

input:focus, select:focus, textarea:focus {
    border-color: #df6089;
    box-shadow: 0 0 0 3px #f9dce6;
}

textarea {
    min-height: 100px;
    resize: vertical;
}

.hint {
    color: #8b7d86;
    font-size: 12px;
    margin-top: 6px;
}

button {
    width: 100%;
    padding: 13px;
    margin-top: 25px;
    border: none;
    border-radius: 10px;
    background: #d94f7d;
    color: white;
    font-family: inherit;
    font-size: 15px;
    font-weight: 600;
    cursor: pointer;
}

button:hover {
    background: #bd3765;
}

.message {
    padding: 12px;
    border-radius: 8px;
    font-size: 13px;
    margin-bottom: 18px;
}

.success {
    color: #176b3a;
    background: #e8f8ee;
}

.error {
    color: #b4233d;
    background: #fff0f2;
}

@media (max-width: 480px) {
    .form-card {
        padding: 24px 18px;
    }

    h1 {
        font-size: 24px;
    }
}
</style>
</head>

<body>

<div class="container">

    <a class="back" href="dashboard.php">← Back to Dashboard</a>

    <div class="form-card">

        <h1>🍕 Add New Food</h1>

        <p class="subtitle">
            Enter food details to add an item to your menu.
        </p>

        <?php if ($message !== ""): ?>
            <div class="message <?= htmlspecialchars($messageType) ?>">
                <?= htmlspecialchars($message) ?>
            </div>
        <?php endif; ?>

        <form method="POST">

            <label for="food_name">Food Name</label>

            <input
                type="text"
                id="food_name"
                name="food_name"
                placeholder="e.g. Veg Momo"
                required
            >

            <label for="category_id">Category</label>

            <select id="category_id" name="category_id" required>

                <option value="">Select Category</option>

                <?php if ($categories): ?>
                    <?php while ($cat = $categories->fetch_assoc()): ?>

                        <option value="<?= (int)$cat["category_id"] ?>">
                            <?= htmlspecialchars($cat["category_name"]) ?>
                        </option>

                    <?php endwhile; ?>
                <?php endif; ?>

            </select>

            <label for="price">Price (Rs.)</label>

            <input
                type="number"
                id="price"
                name="price"
                min="0.01"
                step="0.01"
                placeholder="e.g. 180"
                required
            >

            <label for="image">Food Image URL</label>

            <input
                type="url"
                id="image"
                name="image"
                placeholder="Paste food image URL here"
            >

            <p class="hint">
                Copy an image address from Google Images and paste it here.
            </p>

            <label for="description">Description</label>

            <textarea
                id="description"
                name="description"
                placeholder="Write a short description of the food..."
            ></textarea>

            <button type="submit">+ Add Food Item</button>

        </form>

    </div>

</div>

</body>
</html>
