
<?php
session_start();
require_once "db.php";

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['count' => 0]);
    exit;
}

$user_id = (int)$_SESSION['user_id'];

$sql = "SELECT COUNT(*) AS total
        FROM orders
        WHERE user_id = ?
        AND confirmed_at IS NOT NULL";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    echo json_encode(['count' => 0]);
    exit;
}

mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_assoc($result);

echo json_encode([
    'count' => (int)$row['total']
]);

mysqli_stmt_close($stmt);
?>
