<?php
include 'connect.php';

$user_id = $_SESSION['user_id'];
$recipe_id = $_GET['id'];

/* Add to wishlist */
$conn->query("
INSERT IGNORE INTO wishlist (user_id, recipe_id)
VALUES ($user_id, $recipe_id)
");

/* Fetch ingredients */
$result = $conn->query("
SELECT ingredient_name FROM recipe_ingredients
WHERE recipe_id=$recipe_id
");

while ($row = $result->fetch_assoc()) {
    $conn->query("
    INSERT INTO pantry (user_id, ingredient_name, quantity, unit)
    VALUES ($user_id, '{$row['ingredient_name']}', 1, 'unit')
    ON DUPLICATE KEY UPDATE quantity = quantity + 1
    ");
}

header("Location: wishlist.php");
?>
