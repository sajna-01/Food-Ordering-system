
<?php
header("Content-Type: application/json; charset=UTF-8");

require_once "db.php";

$sql = "SELECT
            f.food_id,
            f.food_name,
            f.price,
            f.image,
            f.description,
            c.category_name
        FROM food_items f
        LEFT JOIN categories c
            ON f.category_id = c.category_id
        ORDER BY f.food_id DESC";

$result = mysqli_query($conn, $sql);

if (!$result) {
    http_response_code(500);
    echo json_encode([
        "error" => "Unable to load food items."
    ]);
    exit;
}

$foods = [];

while ($row = mysqli_fetch_assoc($result)) {
    $foods[] = $row;
}

echo json_encode($foods);
?>
