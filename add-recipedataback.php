<?php
// Connect to database
$conn = new mysqli("localhost", "root", "", "flavourtrack");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// Sanitize inputs
$title = $_POST['title'];
$servings = $_POST['servings'];
$description = $_POST['description'];
$prep_time = $_POST['prep_time'];
$cook_time = $_POST['cook_time'];
$tags = $_POST['tags'];

// Insert recipe
$stmt = $conn->prepare("INSERT INTO recipes (title, servings, description, prep_time, cook_time, tags) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param("sissss", $title, $servings, $description, $prep_time, $cook_time, $tags);
$stmt->execute();
$recipe_id = $stmt->insert_id;
$stmt->close();

// Insert ingredients
foreach ($_POST['ingredient_name'] as $i => $name) {
  $qty = $_POST['ingredient_qty'][$i];
  $unit = $_POST['ingredient_unit'][$i];
  $stmt = $conn->prepare("INSERT INTO ingredients (recipe_id, name, qty, unit) VALUES (?, ?, ?, ?)");
  $stmt->bind_param("isss", $recipe_id, $name, $qty, $unit);
  $stmt->execute();
  $stmt->close();
}

// Insert instructions
foreach ($_POST['instruction_steps'] as $step_num => $step_text) {
  $stmt = $conn->prepare("INSERT INTO instructions (recipe_id, step_num, step_text) VALUES (?, ?, ?)");
  $stmt->bind_param("iis", $recipe_id, $step_num + 1, $step_text);
  $stmt->execute();
  $stmt->close();
}

echo "Recipe added successfully!";
$conn->close();
?>
<?php
include 'connect.php';

$user_id = $_SESSION['user_id'];

$title = $_POST['title'];
$description = $_POST['description'];
$time = $_POST['time'];
$servings = $_POST['servings'];
$category = $_POST['category'];

$stmt = $conn->prepare("
INSERT INTO recipes (user_id, title, description, cook_time, servings, category)
VALUES (?, ?, ?, ?, ?, ?)
");
$stmt->bind_param("isssis", $user_id, $title, $description, $time, $servings, $category);
$stmt->execute();

$recipe_id = $stmt->insert_id;

/* Ingredients */
foreach ($_POST['ingredients'] as $ing) {
    $stmt = $conn->prepare("
    INSERT INTO recipe_ingredients (recipe_id, ingredient_name)
    VALUES (?, ?)
    ");
    $stmt->bind_param("is", $recipe_id, $ing);
    $stmt->execute();
}

header("Location: home.php");
?>