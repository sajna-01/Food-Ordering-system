
<?php
session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit();
}

require_once "../db.php";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    exit("Invalid food ID. Please go back to Manage Food.");
}

$stmt = $conn->prepare(
    "SELECT food_id, category_id, food_name, price, image, description
     FROM food_items WHERE food_id = ?"
);
$stmt->bind_param("i", $id);
$stmt->execute();
$food = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$food) {
    exit("Food item not found.");
}

$categories = $conn->query(
    "SELECT category_id, category_name
     FROM categories ORDER BY category_id"
);

$message = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["food_name"] ?? "");
    $category_id = filter_input(
        INPUT_POST, "category_id", FILTER_VALIDATE_INT
    );
    $price = filter_input(INPUT_POST, "price", FILTER_VALIDATE_FLOAT);
    $image = trim($_POST["image"] ?? "");
    $description = trim($_POST["description"] ?? "");

    if ($name === "" || !$category_id ||
        $price === false || $price === null || $price < 0) {
        $error = "Please enter a valid name, category and price.";
    } else {
        $check = $conn->prepare(
            "SELECT category_id FROM categories WHERE category_id = ?"
        );
        $check->bind_param("i", $category_id);
        $check->execute();
        $validCategory = $check->get_result()->num_rows > 0;
        $check->close();

        if (!$validCategory) {
            $error = "Please select a valid category.";
        } else {
            $update = $conn->prepare(
                "UPDATE food_items
                 SET category_id = ?, food_name = ?, price = ?,
                     image = ?, description = ?
                 WHERE food_id = ?"
            );

            $update->bind_param(
                "isdssi",
                $category_id,
                $name,
                $price,
                $image,
                $description,
                $id
            );

            if ($update->execute()) {
                $update->close();
                header("Location: manage_food.php?updated=1");
                exit();
            } else {
                $error = "Could not update food. Please try again.";
                $update->close();
            }
        }
    }

    // Keep entered values if validation fails.
    $food["food_name"] = $name;
    $food["category_id"] = $category_id ?: $food["category_id"];
    $food["price"] = $_POST["price"] ?? $food["price"];
    $food["image"] = $image;
    $food["description"] = $description;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Food | Foodie Admin</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
* { box-sizing: border-box; }

body {
    margin: 0;
    padding: 30px 15px;
    font-family: 'Poppins', sans-serif;
    background: #FADADD;
    color: #444;
}

.card {
    width: 100%;
    max-width: 520px;
    margin: 15px auto;
    padding: 28px;
    background: white;
    border-radius: 16px;
    box-shadow: 0 5px 22px rgba(180, 100, 130, 0.10);
}

h1 {
    text-align: center;
    color: #d85d83;
    font-size: 25px;
    margin: 0 0 22px;
}

label {
    display: block;
    margin: 13px 0 6px;
    font-size: 13px;
    font-weight: 500;
}

input, select, textarea {
    width: 100%;
    padding: 11px;
    border: 1px solid #efd6e0;
    border-radius: 8px;
    font-family: inherit;
    font-size: 13px;
    outline-color: #f393a3;
}

textarea {
    resize: vertical;
    min-height: 75px;
}

button, .back {
    display: inline-block;
    padding: 11px 16px;
    border: none;
    border-radius: 8px;
    background: #f393a3;
    color: white;
    font-family: inherit;
    font-size: 13px;
    text-decoration: none;
    cursor: pointer;
}

button { width: 100%; margin-top: 20px; }

.back {
    display: block;
    text-align: center;
    margin-top: 10px;
    background: #888;
}

.error {
    background: #fff0f0;
    color: #c0394b;
    padding: 10px;
    border-radius: 8px;
    font-size: 13px;
}

@media (max-width: 480px) {
    .card { padding: 20px; }
}
</style>
</head>

<body>
<div class="card">
    <h1>Edit Food Item</h1>

    <?php if ($error !== ""): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST">
        <label>Food Name</label>
        <input type="text" name="food_name" required
               value="<?= htmlspecialchars($food["food_name"]) ?>">

        <label>Category</label>
        <select name="category_id" required>
            <?php while ($cat = $categories->fetch_assoc()): ?>
                <option value="<?= (int)$cat["category_id"] ?>"
                    <?= (int)$cat["category_id"] === (int)$food["category_id"] ? "selected" : "" ?>>
                    <?= htmlspecialchars($cat["category_name"]) ?>
                </option>
            <?php endwhile; ?>
        </select>

        <label>Price (Rs.)</label>
        <input type="number" name="price" min="0" step="0.01"
               required value="<?= htmlspecialchars((string)$food["price"]) ?>">

        <label>Image Path or URL</label>
        <input type="text" name="image"
               value="<?= htmlspecialchars($food["image"] ?? "") ?>">

        <label>Description</label>
        <textarea name="description"><?= htmlspecialchars($food["description"] ?? "") ?></textarea>

        <button type="submit">Save Changes</button>
    </form>

    <a class="back" href="manage_food.php">Back to Manage Food</a>
</div>
</body>
</html>
