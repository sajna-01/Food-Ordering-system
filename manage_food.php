
<?php
session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit();
}

require_once "../db.php";

// Display food items in ascending ID order
$sql = "SELECT food_id, food_name, price, image, description, category_id
        FROM food_items
        ORDER BY food_id ASC";

$result = $conn->query($sql);

if (!$result) {
    die("Error loading food items: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Manage Food | Foodie Admin</title>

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
    max-width: 1100px;
    margin: 0 auto;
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
    margin: 0;
    color: #d85d83;
    font-size: 26px;
}

.subtitle {
    color: #888;
    font-size: 13px;
    margin-top: 5px;
}

.btn {
    display: inline-block;
    padding: 9px 15px;
    border: none;
    border-radius: 8px;
    background: #f393a3;
    color: white;
    text-decoration: none;
    font-size: 12px;
    font-family: inherit;
    cursor: pointer;
}

.btn:hover {
    opacity: 0.85;
}

.card {
    background: white;
    padding: 20px;
    border-radius: 14px;
    box-shadow: 0 5px 20px rgba(180, 100, 130, 0.08);
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 650px;
}

th, td {
    text-align: left;
    padding: 13px 10px;
    border-bottom: 1px solid #f4e5eb;
    font-size: 12px;
    vertical-align: middle;
}

th {
    background: #fff1f5;
    color: #b94e72;
    font-weight: 600;
}

td img {
    width: 48px;
    height: 42px;
    object-fit: cover;
    border-radius: 7px;
}

.actions {
    display: flex;
    gap: 6px;
}

.edit {
    background: #6c9be8;
}

.delete {
    background: #e66d7c;
}

.empty {
    text-align: center;
    padding: 30px;
    color: #888;
}

.back {
    margin-top: 20px;
}

@media (max-width: 600px) {
    body {
        padding: 15px;
    }

    h1 {
        font-size: 22px;
    }

    .card {
        padding: 10px;
    }
}
</style>
</head>

<body>

<div class="container">

    <div class="header">

        <div>
            <h1>Manage Food Items</h1>
            <div class="subtitle">
                View and manage your food menu.
            </div>
        </div>

        <a class="btn" href="add_food.php">
            + Add New Food
        </a>

    </div>

    <div class="card">

        <table>

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Food Name</th>
                    <th>Price (Rs.)</th>
                    <th>Description</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

            <?php if ($result->num_rows > 0): ?>

                <?php while ($food = $result->fetch_assoc()): ?>

                    <tr>

                        <td>
                            <?= (int)$food["food_id"] ?>
                        </td>

                        <td>
                            <?php if (!empty($food["image"])): ?>

                                <img
                                    src="../<?= htmlspecialchars($food["image"]) ?>"
                                    alt="Food image"
                                    onerror="this.style.display='none'">

                            <?php else: ?>

                                —

                            <?php endif; ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($food["food_name"]) ?>
                        </td>

                        <td>
                            Rs. <?= number_format((float)$food["price"], 2) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($food["description"] ?? "") ?>
                        </td>

                        <td>

                            <div class="actions">

                                <a class="btn edit"
                                   href="edit_food.php?id=<?= (int)$food["food_id"] ?>">
                                   Edit
                                </a>

                                <a class="btn delete"
                                   href="delete_food.php?id=<?= (int)$food["food_id"] ?>">
                                   Delete
                                </a>

                            </div>

                        </td>

                    </tr>

                <?php endwhile; ?>

            <?php else: ?>

                <tr>
                    <td colspan="6" class="empty">
                        No food items found. Please add food first.
                    </td>
                </tr>

            <?php endif; ?>

            </tbody>

        </table>

    </div>

    <div class="back">

        <a class="btn" href="dashboard.php">
            ← Back to Dashboard
        </a>

    </div>

</div>

</body>
</html>
