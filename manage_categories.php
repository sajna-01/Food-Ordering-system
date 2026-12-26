
<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

require_once "../db.php";

$success = "";
$error = "";

// Add Category
if (isset($_POST['add_category'])) {
    $category_name = trim($_POST['category_name']);

    if ($category_name === "") {
        $error = "Please enter category name.";
    } else {
        $stmt = $conn->prepare(
            "INSERT INTO categories (category_name) VALUES (?)"
        );
        $stmt->bind_param("s", $category_name);

        if ($stmt->execute()) {
            header("Location: manage_categories.php");
            exit();
        } else {
            $error = "Category already exists or could not be added.";
        }

        $stmt->close();
    }
}

// Update Category
if (isset($_POST['update_category'])) {
    $category_id = (int)$_POST['category_id'];
    $category_name = trim($_POST['category_name']);

    if ($category_id <= 0 || $category_name === "") {
        $error = "Invalid category information.";
    } else {
        $stmt = $conn->prepare(
            "UPDATE categories
             SET category_name = ?
             WHERE category_id = ?"
        );

        $stmt->bind_param("si", $category_name, $category_id);

        if ($stmt->execute()) {
            header("Location: manage_categories.php");
            exit();
        } else {
            $error = "Could not update category.";
        }

        $stmt->close();
    }
}

// Delete Category
if (isset($_GET['delete'])) {
    $category_id = (int)$_GET['delete'];

    if ($category_id > 0) {
        $stmt = $conn->prepare(
            "DELETE FROM categories WHERE category_id = ?"
        );

        $stmt->bind_param("i", $category_id);

        if ($stmt->execute() && $stmt->affected_rows > 0) {
            header("Location: manage_categories.php");
            exit();
        } else {
            $error = "Cannot delete category. It may be used by food items.";
        }

        $stmt->close();
    } else {
        $error = "Invalid category ID.";
    }
}

// Fetch Categories
$result = $conn->query(
    "SELECT * FROM categories ORDER BY category_id ASC"
);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Manage Categories | Foodie Admin</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: #FFF5F8;
    color: #444;
    padding: 30px;
}

.container {
    max-width: 1000px;
    margin: auto;
}

.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
    flex-wrap: wrap;
    gap: 12px;
}

h1 {
    color: #d94f78;
}

.subtitle {
    color: #888;
    margin-top: 8px;
}

.btn {
    padding: 10px 16px;
    border-radius: 6px;
    text-decoration: none;
    border: none;
    cursor: pointer;
    font-size: 14px;
}

.back-btn {
    background: #f393a3;
    color: white;
}

.card {
    background: white;
    padding: 25px;
    border-radius: 12px;
    margin-bottom: 25px;
    box-shadow: 0 4px 15px rgba(200,100,130,0.08);
}

h2 {
    color: #8e3854;
    margin-bottom: 18px;
    font-size: 20px;
}

input {
    padding: 12px;
    width: 100%;
    border: 1px solid #e8b9c8;
    border-radius: 6px;
    margin-bottom: 12px;
}

.add-btn {
    background: #d94f78;
    color: white;
}

.update-btn {
    background: #d94f78;
    color: white;
}

.edit-btn {
    background: #f393a3;
    color: white;
}

.delete-btn {
    background: #dc6678;
    color: white;
}

table {
    width: 100%;
    border-collapse: collapse;
}

th, td {
    padding: 14px;
    text-align: left;
    border-bottom: 1px solid #f3e1e7;
}

th {
    background: #FCE7EF;
    color: #8e3854;
}

.success {
    background: #e5f7e9;
    color: #26743a;
    padding: 13px;
    margin-bottom: 18px;
    border-radius: 7px;
}

.error {
    background: #ffe6e6;
    color: #a12626;
    padding: 13px;
    margin-bottom: 18px;
    border-radius: 7px;
}

.actions {
    display: flex;
    gap: 7px;
    flex-wrap: wrap;
}

@media(max-width:600px) {
    body {
        padding: 15px;
    }

    .card {
        padding: 15px;
    }

    table {
        min-width: 500px;
    }

    .table-wrapper {
        overflow-x: auto;
    }
}
</style>
</head>

<body>

<div class="container">

<div class="header">
    <div>
        <h1>Manage Categories</h1>
        <p class="subtitle">Add, edit and manage food categories.</p>
    </div>

    <a href="dashboard.php" class="btn back-btn">
        Back to Dashboard
    </a>
</div>

<?php if ($success): ?>
    <div class="success">
        <?= htmlspecialchars($success) ?>
    </div>
<?php endif; ?>

<?php if ($error): ?>
    <div class="error">
        <?= htmlspecialchars($error) ?>
    </div>
<?php endif; ?>

<div class="card">

<h2>Add New Category</h2>

<form method="POST">
    <input
        type="text"
        name="category_name"
        placeholder="Enter category name"
        maxlength="100"
        required
    >

    <button type="submit" name="add_category" class="btn add-btn">
        Add Category
    </button>
</form>

</div>

<div class="card">

<h2>All Categories</h2>

<div class="table-wrapper">
<table>

<thead>
<tr>
    <th>Category ID</th>
    <th>Category Name</th>
    <th>Actions</th>
</tr>
</thead>

<tbody>

<?php if ($result && $result->num_rows > 0): ?>

<?php while ($row = $result->fetch_assoc()): ?>

<tr>
    <td><?= (int)$row['category_id'] ?></td>

    <td>
        <?= htmlspecialchars($row['category_name']) ?>
    </td>

    <td>
        <div class="actions">

        <button
            class="btn edit-btn"
            type="button"
            onclick="editCategory(
                <?= (int)$row['category_id'] ?>,
                <?= htmlspecialchars(json_encode($row['category_name']), ENT_QUOTES, 'UTF-8') ?>
            )"
        >
            Edit
        </button>

        <a
            class="btn delete-btn"
            href="manage_categories.php?delete=<?= (int)$row['category_id'] ?>"
        >
            Delete
        </a>

        </div>
    </td>
</tr>

<?php endwhile; ?>

<?php else: ?>

<tr>
    <td colspan="3">No categories found.</td>
</tr>

<?php endif; ?>

</tbody>
</table>
</div>
</div>

</div>

<script>
function editCategory(id, name) {
    let newName = prompt("Enter new category name:", name);

    if (newName === null) return;

    newName = newName.trim();

    if (newName === "") {
        alert("Category name cannot be empty.");
        return;
    }

    let form = document.createElement("form");
    form.method = "POST";

    let idInput = document.createElement("input");
    idInput.type = "hidden";
    idInput.name = "category_id";
    idInput.value = id;

    let nameInput = document.createElement("input");
    nameInput.type = "hidden";
    nameInput.name = "category_name";
    nameInput.value = newName;

    let submitInput = document.createElement("input");
    submitInput.type = "hidden";
    submitInput.name = "update_category";
    submitInput.value = "1";

    form.appendChild(idInput);
    form.appendChild(nameInput);
    form.appendChild(submitInput);

    document.body.appendChild(form);
    form.submit();
}
</script>

</body>
</html>
