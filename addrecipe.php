<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Add Recipe| FlavourTrack</title>
<style>
body {
  font-family: Arial, sans-serif;
  background: #f9f9f9;
  margin: 0;
}

header {
  background: #c4a59cff;
  color: white;
  padding: 1em;
  text-align: center;
}

nav a {
  margin: 0 1em;
  color: white;
  text-decoration: none;
}

.form-wrapper {
  max-width: 600px;
  margin: 2em auto;
  background: white;
  padding: 2em;
  border-radius: 8px;
  box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

form label {
  display: block;
  margin-top: 1em;
  font-weight: bold;
}

form input, form textarea, form select {
  width: 100%;
  padding: 0.7em;
  margin-top: 0.5em;
  border: 1px solid #ddd;
  border-radius: 4px;
}

button {
  margin-top: 1em;
  padding: 0.7em 1.5em;
  background: #a97d70ff;
  color: white;
  border: none;
  border-radius: 4px;
  cursor: pointer;
}
button:hover {
  background: #e85c2f;
}

    
</style>
</head>
<body>
  <header>
    <h1>FlavourTrack</h1>
    <nav>
      <a href="home.php">Back to Home</a>
    </nav>
  </header>

  <main class="form-wrapper">
    <h2>Add a New Recipe</h2>
    <form id="recipeForm" action="add_recipe.php" method="post">
      <label>Recipe Title</label>
      <input type="text" name="title" required>

      <label>Short Description</label>
      <textarea name="description" rows="3" required></textarea>

      <label>Cooking Time (minutes)⏱️</label>
      <input type="number" name="time" min="1" required>

      <label>Servings🍽️</label>
      <input type="number" name="servings" min="1" required>

      <label>Category🏷️</label>
      <select name="category" required>
        <option value="Vegetarian">Vegetarian</option>
        <option value="Non-Vegetarian">Non-Vegetarian</option>
        <option value="Dessert">Dessert</option>
        <option value="Quick Meal">Quick Meal</option>
      </select>

      <label>Ingredients</label>
      <div id="ingredientList">
        <input type="text" name="ingredients[]" placeholder="Ingredient 1" required>
      </div>
      <button type="button" onclick="addIngredient()">+ Add Ingredient</button>

      <button type="submit">Save Recipe</button>
    </form>
  </main>

  <script>
    function addIngredient() {
      const container = document.getElementById("ingredientList");
      const input = document.createElement("input");
      input.type = "text";
      input.name = "ingredients[]";
      input.placeholder = `Ingredient ${container.children.length + 1}`;
      input.required = true;
      container.appendChild(input);
    }
  </script>
</body>
</html>


<?php
include 'connect.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $time = $_POST['time'];
    $servings = $_POST['servings'];
    $category = $_POST['category'];
    $ingredients = $_POST['ingredients'];

    $ingredientList = implode(",", array_map('trim', $ingredients));

    $query = "INSERT INTO recipes (title, description, time, servings, category, ingredients)
              VALUES ('$title', '$description', '$time', '$servings', '$category', '$ingredientList')";

    if ($conn->query($query) === TRUE) {
        header("Location: home.html");
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
<?php
include 'connect.php';
$result = $conn->query("SELECT * FROM recipes ORDER BY id DESC");
while ($row = $result->fetch_assoc()) {
  echo "<div class='recipe-card'>
          <h3>{$row['title']}</h3>
          <p><strong>Category:</strong> {$row['category']}</p>
          <p><strong>Time:</strong> {$row['time']} min | <strong>Servings:</strong> {$row['servings']}</p>
          <p>{$row['description']}</p>
        </div>";
}
?>