<?php
// PHP Placeholder Data for Garlic Bread
$recipe_data = [
    'name' => 'Garlic Bread',
    'description' => 'Crispy, buttery bread infused with garlic and herbs, perfect as a side or snack.',
    'prep_time' => '10m',
    'cook_time' => '15m',
    'total_time' => '25m',
    'default_servings' => 6,
    'tags' => ['Snack', 'Side Dish', 'Quick'],
    'base_ingredients' => [
        ['name' => 'French baguette', 'quantity' => 1, 'unit' => 'loaf'],
        ['name' => 'Unsalted butter (softened)', 'quantity' => 100, 'unit' => 'g'],
        ['name' => 'Garlic (minced)', 'quantity' => 4, 'unit' => 'cloves'],
        ['name' => 'Parsley (chopped)', 'quantity' => 2, 'unit' => 'tbsp'],
        ['name' => 'Olive oil', 'quantity' => 1, 'unit' => 'tbsp'],
        ['name' => 'Salt', 'quantity' => 0.5, 'unit' => 'tsp'],
    ],
    'instructions' => [
        'Preheat oven to 180°C (350°F).',
        'Slice baguette in half lengthwise.',
        'In a bowl, mix softened butter, minced garlic, parsley, olive oil, and salt.',
        'Spread the garlic butter mixture evenly over the bread halves.',
        'Place bread on a baking sheet and bake for 12–15 minutes until golden and crispy.',
        'Slice into pieces and serve warm.',
    ]
];

// PHP logic for ingredient scaling (assuming default servings)
$current_servings = $recipe_data['default_servings'];
$scaling_factor = 1; // 6/6 = 1

/*
if (isset($_GET['servings']) && is_numeric($_GET['servings'])) {
    $current_servings = (int)$_GET['servings'];
    $scaling_factor = $current_servings / $recipe_data['default_servings'];
}
*/
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recipe: <?php echo htmlspecialchars($recipe_data['name']); ?></title>
    <link rel="stylesheet" href="a.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

    <header class="navbar">
        <div class="navbar-left">
            <span class="logo">FlavourTrack</span>
            <span class="page-title">Recipe Manager</span>
        </div>
        <div class="navbar-center">
        <a href="home.php" class="nav-btn"><i class="fas fa-arrow-left"></i> Back</a>
            <a href="home.php" class="nav-btn"><i class="fas fa-home"></i> Home</a>
            <a href="addrecipe.php" class="nav-btn"><i class="fas fa-plus"></i> Add Recipe</a>
            <a href="#" class="nav-btn">Multi Calculator</a>
            <a href="Pantry.php" class="nav-btn">Pantry</a>
            <a href="wishlist.php" class="nav-btn"><i class="fas fa-list-ul"></i> Wishlist</a>  </div>
        <div class="navbar-right">
            <a href="#" class="nav-icon-link"><i class="fas fa-bell"></i></a>
            <div class="user-avatar">L</div>
        </div>
    </header>

    <main class="container">
        <div class="recipe-header">
            <h1 class="recipe-main-title"><?php echo htmlspecialchars($recipe_data['name']); ?></h1>
            <button class="btn btn-wishlist"><i class="fas fa-heart"></i></button>
        </div>
        
        <div class="recipe-details-card">
            <h2 class="recipe-title-small"><?php echo htmlspecialchars($recipe_data['name']); ?></h2>
            <p class="recipe-description-small"><?php echo htmlspecialchars($recipe_data['description']); ?></p>

            <div class="recipe-meta-row">
                <div class="meta-box">
                    <span class="meta-label">Prep Time</span>
                    <span class="meta-value"><?php echo $recipe_data['prep_time']; ?></span>
                </div>
                <div class="meta-box">
                    <span class="meta-label">Cook Time</span>
                    <span class="meta-value"><?php echo $recipe_data['cook_time']; ?></span>
                </div>
                <div class="meta-box">
                    <span class="meta-label">Total Time</span>
                    <span class="meta-value"><?php echo $recipe_data['total_time']; ?></span>
                </div>
                <div class="meta-box">
                    <span class="meta-label">Servings</span>
                    <span class="meta-value"><?php echo $current_servings; ?></span>
                </div>
            </div>

            <div class="recipe-tags-list">
                <?php foreach ($recipe_data['tags'] as $tag): ?>
                    <span class="tag tag-recipe-item"><?php echo htmlspecialchars($tag); ?></span>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="two-column-layout">
            
            <div class="calculator-panel panel">
                <div class="panel-header">
                    <i class="fas fa-calculator panel-icon"></i>
                    <h3>Ingredient Calculator</h3>
                </div>

                <div class="servings-input-group">
                    <label>Servings</label>
                    <div class="input-with-icon">
                        <input type="number" value="<?php echo $current_servings; ?>">
                        <i class="fas fa-redo-alt input-icon"></i>
                    </div>
                </div>

                <h4>Scaled Ingredients</h4>
                <div class="ingredients-list">
                    <?php foreach ($recipe_data['base_ingredients'] as $ing): ?>
                        <?php 
                            $scaled_qty = $ing['quantity'] * $scaling_factor;
                            $display_qty = round($scaled_qty, 2);
                        ?>
                        <div class="ingredient-item">
                            <span class="ingredient-name"><?php echo htmlspecialchars($ing['name']); ?></span>
                            <span class="ingredient-qty"><?php echo $display_qty . ' ' . ($ing['unit'] ?? ''); ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="instructions-panel panel">
                <div class="panel-header">
                    <h3>Instructions</h3>
                </div>

                <ol class="instruction-steps">
                    <?php foreach ($recipe_data['instructions'] as $step): ?>
                        <li>
                            <div class="step-number"></div>
                            <p><?php echo htmlspecialchars($step); ?></p>
                        </li>
                    <?php endforeach; ?>
                </ol>
            </div>
        </div>
    </main>
</body>
</html>