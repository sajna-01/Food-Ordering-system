
<?php
session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit();
}

require_once "../db.php";

$search = "";

if (isset($_GET["search"])) {
    $search = trim($_GET["search"]);
}

$sql = "SELECT user_id, full_name, email, phone FROM users
        WHERE full_name LIKE ?
        OR email LIKE ?
        OR phone LIKE ?
        ORDER BY user_id DESC";

$stmt = $conn->prepare($sql);

$searchTerm = "%" . $search . "%";
$stmt->bind_param("sss", $searchTerm, $searchTerm, $searchTerm);

$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Manage Users | Foodie Admin</title>

<style>
body {
    margin: 0;
    padding: 25px;
    font-family: Arial, sans-serif;
    background: #fce7ef;
}

.container {
    background: white;
    padding: 25px;
    border-radius: 15px;
}

h2 {
    color: #d45d82;
}

.search-box {
    display: flex;
    gap: 10px;
    margin-top: 20px;
    margin-bottom: 20px;
}

.search-box input {
    padding: 12px;
    width: 300px;
    border: 1px solid #ddd;
    border-radius: 8px;
    outline: none;
}

.search-box button {
    padding: 12px 20px;
    background: #e87998;
    color: white;
    border: none;
    border-radius: 8px;
    cursor: pointer;
}

.reset {
    padding: 12px 20px;
    background: #888;
    color: white;
    text-decoration: none;
    border-radius: 8px;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

th {
    background: #fff0f5;
    color: #b65376;
}

th, td {
    padding: 14px;
    text-align: left;
    border-bottom: 1px solid #eee;
}

tr:hover {
    background: #fff8fa;
}

.back {
    display: inline-block;
    margin-bottom: 15px;
    background: #e87998;
    color: white;
    padding: 10px 18px;
    text-decoration: none;
    border-radius: 8px;
}
</style>
</head>

<body>

<div class="container">

<a href="dashboard.php" class="back">Back to Dashboard</a>

<h2>Manage Users</h2>
<p>View and search registered customers.</p>

<form method="GET" class="search-box">

<input
type="text"
name="search"
placeholder="Search name, email or phone..."
value="<?php echo htmlspecialchars($search); ?>"
>

<button type="submit">Search</button>

<a href="manage_users.php" class="reset">Reset</a>

</form>

<table>

<thead>
<tr>
<th>User ID</th>
<th>Full Name</th>
<th>Email</th>
<th>Phone</th>
</tr>
</thead>

<tbody>

<?php
if ($result && $result->num_rows > 0) {

    while ($user = $result->fetch_assoc()) {
?>

<tr>
<td><?php echo htmlspecialchars($user['user_id']); ?></td>
<td><?php echo htmlspecialchars($user['full_name']); ?></td>
<td><?php echo htmlspecialchars($user['email']); ?></td>
<td><?php echo htmlspecialchars($user['phone']); ?></td>
</tr>

<?php
    }

} else {
    echo "<tr><td colspan='4'>No users found.</td></tr>";
}
?>

</tbody>
</table>

</div>

</body>
</html>
