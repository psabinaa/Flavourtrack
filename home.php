<?php
include 'connect.php';

$result = $conn->query("
SELECT * FROM recipes ORDER BY created_at DESC
");

while ($row = $result->fetch_assoc()) {
    echo "
    <div class='recipe-card'>
        <h3>{$row['title']}</h3>
        <p>{$row['description']}</p>
        <a href='wishlist_add.php?id={$row['recipe_id']}'>❤️ Wishlist</a>
    </div>";
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>FlavourTrack Home</title>
  <link rel="stylesheet" href="stylehome.css">
</head>
<body>
  <header class="top-bar">
    <h1>FlavourTrack Recipe Management App</h1>
    <div class="nav-buttons">
       <button type="button" onclick="window.location.href='addrecipe.php'">Add Recipe</button>
   <button type="button" onclick="window.location.href='Pantry.php'">Pantry</button>
      <button onclick="logout()">Logout</button>
    </div>
  </header>

  <section class="search-filter">
    <input type="text" placeholder="Search recipes, ingredients...">
    <div class="tags">
      <span>
      <button class="tag1" data-tab="signup">Asian
      <button class="tag2" data-tab="signup">Breakfast</button>
   <button class="tag3" data-tab="signup">Classic</button>
    <button class="tag4" data-tab="signup">Cookies</button>

    <button class="tag5" data-tab="signup">Dessert</button>

    <button class="tag6" data-tab="signup">Garlic</button>

    <button class="tab" data-tab="signup">Healthy</button>

   <button class="tab" data-tab="signup">Italian</button>

   <button class="tab" data-tab="signup">Pasta</button>

    <button class="tab" data-tab="signup">Protein</button>

    <button class="tab" data-tab="signup">Quick</button>

    <button class="tab" data-tab="signup">Salad</button>

    <button class="tab" data-tab="signup">Side Dish</button>

   <button class="tab" data-tab="signup">Sweet</button>

    <button class="tab" data-tab="signup">Vegetarian</button>

    </span>
    </div>
  </section>

  <section class="recipe-grid">
    <div class="recipe-card">
      <h3>Classic Pasta Carbonara</h3>
      <p>A traditional Italian pasta dish with eggs, cheese, and pancetta</p>
      <p>⏱️ 25m | 🍽️ Serves 4 | 🏷️ Italian, Quick, Pasta</p>
      <p>🧂 Ingredients: 5</p>
      <button type="button" onclick="window.location.href='a.php'">View Recipe</button>
    </div>

    <div class="recipe-card">
      <h3>Chocolate Chip Cookies</h3>
      <p>Soft and chewy homemade chocolate chip cookies</p>
      <p>⏱️ 27m | 🍽️ Serves 24 | 🏷️ Dessert, Cookies, Sweet</p>
      <p>🧂 Ingredients: 9</p>
      <button type="button" onclick="window.location.href='a2.php'">View Recipe</button>
    </div>

    <div class="recipe-card">
      <h3>Vegetable Stir Fry</h3>
      <p>Quick and healthy vegetable stir fry with ginger and soy sauce</p>
      <p>⏱️ 23m | 🍽️ Serves 2 | 🏷️ Vegetarian, Quick, Healthy</p>
      <p>🧂 Ingredients: 5</p>
      <button type="button" onclick="window.location.href='a3.php'">View Recipe</button>
    </div>

    <div class="recipe-card">
      <h3>Classic Caesar Salad</h3>
      <p>Fresh romaine lettuce with homemade Caesar dressing and croutons</p>
      <p>⏱️ 20m | 🍽️ Serves 4 | 🏷️ Salad, Vegetarian, Classic</p>
      <p>🧂 Ingredients: 7</p>
      <button type="button" onclick="window.location.href='a4.php'">View Recipe</button>
    </div>

    <div class="recipe-card">
      <h3>Garlic Bread</h3>
      <p>Crispy garlic bread perfect as a side dish</p>
      <p>⏱️ 25m | 🍽️ Serves 6 | 🏷️ Side Dish, Quick, Garlic</p>
      <p>🧂 Ingredients: 5</p>
      <button type="button" onclick="window.location.href='a5.php'">View Recipe</button>
    </div>

    <div class="recipe-card">
      <h3>Scrambled Eggs with Herbs</h3>
      <p>Fluffy scrambled eggs with fresh herbs</p>
      <p>⏱️ 10m | 🍽️ Serves 2 | 🏷️ Breakfast, Quick, Protein</p>
      <p>🧂 Ingredients: 5</p>
      <button type="button" onclick="window.location.href='a6.php'">View Recipe</button>
    </div>
  </section>

  <script>
    function logout() {
      alert("Logging out...");
      window.location.href = "Demo.php";
    }
  </script>
</body>
</html>