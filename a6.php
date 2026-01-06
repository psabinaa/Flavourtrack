<?php
// PHP Placeholder Data for Scrambled Eggs with Herbs
$recipe_data = [
    'name' => 'Scrambled Eggs with Herbs',
    'description' => 'Fluffy scrambled eggs enhanced with fresh herbs for a light and flavorful dish.',
    'prep_time' => '5m',
    'cook_time' => '5m',
    'total_time' => '10m',
    'default_servings' => 2,
    'tags' => ['Breakfast', 'Quick', 'Healthy'],
    'base_ingredients' => [
        ['name' => 'Eggs', 'quantity' => 4, 'unit' => 'pcs'],
        ['name' => 'Milk (or cream)', 'quantity' => 2, 'unit' => 'tbsp'],
        ['name' => 'Butter', 'quantity' => 1, 'unit' => 'tbsp'],
        ['name' => 'Salt', 'quantity' => 0.5, 'unit' => 'tsp'],
        ['name' => 'Black pepper', 'quantity' => 0.25, 'unit' => 'tsp'],
        ['name' => 'Fresh parsley (chopped)', 'quantity' => 1, 'unit' => 'tbsp'],
        ['name' => 'Fresh chives (chopped)', 'quantity' => 1, 'unit' => 'tbsp'],
        ['name' => 'Fresh dill (optional)', 'quantity' => 1, 'unit' => 'tsp'],
    ],
    'instructions' => [
        'Crack eggs into a bowl, add milk, salt, and pepper, then whisk until smooth.',
        'Heat butter in a non-stick skillet over medium-low heat.',
        'Pour in the egg mixture and let it sit for a few seconds.',
        'Gently stir with a spatula, pushing eggs from the edges toward the center.',
        'Continue cooking until eggs are softly set but still creamy.',
        'Remove from heat and fold in fresh herbs.',
        'Serve immediately with toast or as a side dish.',
    ]
];

// PHP logic for ingredient scaling (assuming default servings)
$current_servings = $recipe_data['default_servings'];
$scaling_factor = 1; // 2/2 = 1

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
            <a href="wishlist.php" class="nav-btn"><i class="fas fa-list-ul"></i> Wishlist</a>
        </div>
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