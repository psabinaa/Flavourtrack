<?php
$sample_recipes = [
    [
        'title' => 'Classic Steak Carbonara',
        'desc' => 'Rich, creamy pasta with crispy steak...',
        'img' => '../images/R.jpg',
        'prep' => '10 min',
        'cook' => '30.5 min',
        'servings' => '4 Easy'
    ],
    [
        'title' => 'Chocohazelnut Chip Cookies',
        'desc' => 'Gooey, decadent cookies perfect for...',
        'img' => '../images/C.jpg',
        'prep' => '15 min',
        'cook' => '35 min',
        'servings' => '2.5 dozen Easy'
    ],
    [
        'title' => 'Vegetable Stir Fry',
        'desc' => 'A healthy, colorful weeknight meal...',
        'img' => '../images/V.jpg',
        'prep' => '20 min',
        'cook' => '33.8 min',
        'servings' => '3 Med'
    ],
];

// PHP credentials block (for display purposes only)
$demo_credentials = [
    ['user' => 'admin', 'pass' => 'Passwert: 123'],
    ['user' => 'Demo Dennis', 'pass' => 'Password: 221'],
    ['user' => 'Úbere Docent', 'pass' => 'Password: 325']
];
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FlavourTrack - Recipe Management System</title>
    <link rel="stylesheet" href="demo.css">
<body>

    <header class="header-landing">
        <div class="logo">FlavourTrack</div>
      
    </header>
<style>/* --- Root Variables and Base Reset --- */
:root {
    --primary-color: #af784c; /* Green from the Figma design */
    --accent-color: #FFC107; /* Yellow/Gold for accents (if needed) */
    --dark-bg: #121820; /* Dark background for the CTA section */
    --text-dark: #333;
    --text-light: #f4f4f4;
    --light-bg: #fff;
    --shadow-light: 0 2px 4px rgba(0, 0, 0, 0.05);
    --shadow-md: 0 4px 10px rgba(0, 0, 0, 0.1);
}

* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}

body {
    font-family: 'Roboto', sans-serif;
    color: var(--text-dark);
    background-color: #f8f8f8;
    line-height: 1.6;
}
.hero {
    position: relative;
    width: 100%;
    height: 50vh; /* Full viewport height */
    padding: 80px 20px 40px;
    text-align: center;
    background-image: url("images/food.jpg"); 
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
      backdrop-filter: blur(1000px);
  background: 

    z-index: 1;
}
    z-index: 1;
}



.hero-content {
    position: relative;
    z-index: 2;
    padding: 4rem 2rem;
    text-align: center;
    color: black;
}
section {
    padding: 60px 20px;
    max-width: 1200px;
    margin: 0 auto;
    text-align: center;
}

h1, h2, h3, h4 {
    font-weight: 500;
}

/* --- Buttons and Common Elements --- */
.btn {
    display: inline-block;
    padding: 12px 25px;
    border-radius: 6px;
    text-decoration: none;
    font-weight: 500;
    cursor: pointer;
    transition: background-color 0.3s, transform 0.2s;
    margin: 10px;
    border: none;
}

.btn-primary {
    background-color: var(--primary-color);
    color: var(--light-bg);
}

.btn-primary:hover {
    background-color: #b18d66;
}

.btn-secondary {
    background-color: transparent;
    color: var(--primary-color);
    border: 1px solid var(--primary-color);
    padding: 11px 24px;
}

.btn-secondary:hover {
    background-color: rgba(76, 175, 80, 0.1);
}

.divider-title {
    margin: 40px 0 20px 0;
}

.pill {
    background-color: #f0f0f0;
    color: #666;
    padding: 6px 12px;
    border-radius: 50px;
    font-size: 0.75em;
    font-weight: 700;
    letter-spacing: 1px;
}

/* --- Header --- */
.header-landing {
    padding: 20px 40px;
    max-width: 1200px;
    margin: 0 auto;
    display: flex;
    justify-content: flex-start;
    align-items: center;
}

.logo {
    font-size: 1.5em;
    font-weight: 700;
    color: var(--text-dark);
}

/* --- Hero Section --- */
.hero {
    padding: 80px 20px 40px;
    text-align: center;
}

.hero h1 {
    font-size: 3em;
    font-weight: 700;
    color: var(--text-dark);
    margin-bottom: 5px;
    
}

.hero .subtitle {
    color: var(--primary-color);
    font-size: 1.2em;
    margin-bottom: 20px;
}

.hero .tagline {
    max-width: 600px;
    margin: 0 auto 30px;
    color: #666;
}

.hero-features {
    margin-top: 40px;
    border-top: 1px solid #ddd;
    padding-top: 20px;
    display: flex;
    justify-content: center;
    gap: 30px;
    color: #666;
    font-size: 0.9em;
}

.hero-features i {
    color: var(--primary-color);
    margin-right: 8px;
}

/* --- Features Overview Section --- */
.features-overview h2 {
    font-size: 2.2em;
    margin-bottom: 10px;
}

.features-overview .features-tagline {
    max-width: 700px;
    margin: 0 auto;
    color: #666;
}

/* --- Detailed Features Grid --- */
.features-grid-section h3 {
    text-align: left;
    margin-bottom: 20px;
    font-size: 1.5em;
}

.features-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
}
.feature-card:hover{
    transform:scale(1);
    z-index:2;
}
.feature-card {
    text-align: left;
    padding: 25px;
    border-radius: 8px;
    background-color: var(--light-bg);
    box-shadow: var(--shadow-light);
    border: 1px solid #eee;
}

.feature-card i {
    font-size: 1.5em;
    color: var(--primary-color);
    margin-bottom: 15px;
}

.feature-card h4 {
    font-size: 1.1em;
    margin-bottom: 10px;
}

.feature-card p {
    font-size: 0.9em;
    color: #666;
}

/* --- Sample Recipes Section --- */
.sample-recipes h2 {
    font-size: 2.2em;
    margin-bottom: 10px;
}

.sample-recipes .sample-tagline {
    max-width: 700px;
    margin: 0 auto 40px;
    color: #666;
}

.recipe-cards-container {
    display: flex;
    justify-content: center;
    gap: 30px;
    flex-wrap: wrap;
}

.sample-recipe-card {
    width: 300px;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: var(--shadow-md);
    background-color: var(--light-bg);
    text-align: left;
}

.recipe-img {
    height: 180px;
    background-color: #ccc; /* Placeholder */
    background-size: cover;
    background-position: center;
    width: 250px;
    height: 150px;

}

.recipe-details {
    padding: 15px;
}

.recipe-details h4 {
    font-size: 1.1em;
    color: var(--text-dark);
    margin-bottom: 5px;
}

.recipe-details p {
    font-size: 0.85em;
    color: #666;
    margin-bottom: 15px;
    min-height: 30px;
}

.recipe-meta {
    font-size: 0.8em;
    color: #999;
    border-top: 1px solid #eee;
    padding-top: 10px;
    margin-bottom: 10px;
}

.full-recipe-btn {
    display: block;
    text-align: center;
    padding: 8px 0;
    background-color: #f0f0f0;
    color: var(--primary-color);
    text-decoration: none;
    border-radius: 4px;
    font-size: 0.9em;
}
.recipe-img {
    width: 100%;
    height: 200px;
    background-size: cover;
    background-position: center;
    border-radius: 8px;
}

/* --- How It Works Section --- */
.how-it-works {
    background-color: #f4f4f4;
    padding-bottom: 80px;
}

.works-tagline {
    margin-bottom: 40px;
    color: #666;
}

.steps-grid {
    display: flex;
    justify-content: center;
    gap: 40px;
}

.step-card {
    width: 300px;
    text-align: center;
}

.step-number {
    display: inline-block;
    width: 50px;
    height: 50px;
    line-height: 50px;
    background-color: var(--primary-color);
    color: var(--light-bg);
    border-radius: 50%;
    font-size: 1.5em;
    font-weight: 700;
    margin-bottom: 15px;
}

.step-card h4 {
    margin-bottom: 10px;
}

.step-card p {
    color: #666;
}

/* --- CTA Footer Section --- */
.cta-footer {
    background-color: var(--dark-bg);
    color: var(--text-light);
    padding: 80px 20px;
    text-align: center;
}

.cta-footer h2 {
    font-size: 2.5em;
    margin-bottom: 15px;
}

.cta-footer p {
    max-width: 700px;
    margin: 0 auto 30px;
    color: #ccc;
}

.btn-cta {
    background-color: var(--primary-color);
    color: white;
    font-size: 1.1em;
    padding: 15px 35px;
}

.btn-cta i {
    margin-left: 10px;
}

.feature-card:hover{
    transform:scale(1.30);
    z-index:2;
}
/* --- Demo Credentials Block --- */
.demo-credentials {
    padding: 20px;
    text-align: center;
    background-color: #fff;
    border-bottom: 1px solid #eee;
}

.credentials-container {
    display: flex;
    justify-content: center;
    gap: 30px;
    max-width: 900px;
    margin: 0 auto;
}

.cred-item {
    text-align: center;
    font-size: 0.9em;
    color: #666;
}

.cred-item .user {
    font-weight: 500;
    color: var(--text-dark);
    margin-bottom: 5px;
}

/* --- Final Footer --- */
footer {
    padding: 20px 20px;
    text-align: center;
    font-size: 0.8em;
    color: #999;
    border-top: 1px solid #eee;
}

footer a {
    color: #999;
    text-decoration: none;
    margin: 0 5px;
}</style>
    <section class="hero">
        <div class="section-bg"></div>
        <h1>FlavourTrack</h1>
        <p class="subtitle">Your Complete Recipe Management System</p>
        <p class="tagline">Create, manage, and track your recipes with ease. Calculate costs and calories, generate shopping lists, and share culinary creations.</p>
        <div class="hero-actions">
            <a href="loginregister.php" class="btn btn-primary">Get Started</a>
            <a href="#features" class="btn btn-secondary">View More Features</a>
        </div>
        <div class="hero-features">
            <span><i class="fas fa-check-circle"></i> Save Recipes</span>
            <span><i class="fas fa-calculator"></i> Import Calculations</span>
            <span><i class="fas fa-chart-line"></i> Pantry Reduction</span>
        </div>
    </section>

    <section id="features" class="features-overview">
        <div class="divider-title">
            <span class="pill">FEATURES</span>
        </div>
        <h2>Everything You Need for Recipe Management</h2>
        <p class="features-tagline">Create your flavours and space together with FlavourTrack</p>
    </section>

    <section id="features" class="features-grid-section">
        <h3>Features</h3>
        <div class="features-grid">
            <div class="feature-card">
                <i class="fas fa-utensils"></i>
                <h4>Recipe Management</h4>
                <p>Create, edit, organize, and store all your favorite food designs, dishes, and extrusions.</p>
            </div>
            <div class="feature-card">
                <i class="fas fa-apple-alt"></i>
                <h4>Ingredient Calculator</h4>
                <p>Automatically reports ingredients, costs, and calories for everyone.</p>
            </div>
            <div class="feature-card">
                <i class="fas fa-list-ol"></i>
                <h4>Ingredient Calculator</h4>
                <p>Track your ingredients expenses, costs, and plenty more postal and forms.</p>
            </div>
            <div class="feature-card">
                <i class="fas fa-cookie"></i>
                <h4>Pantry Management</h4>
                <p>Track your pantry, expenses costs, ingredients, to make an efeective planner.</p>
            </div>
        </div>
    </section>

    <section class="sample-recipes">
        <div class="divider-title">
            <span class="pill">RECIPES</span>
        </div>
        <h2>Sample Recipes</h2>
        <p class="sample-tagline">Dive in recipes to feel, I can not endure this. Dive in some yummy cook recipes.</p>
        
        <div class="recipe-cards-container">
            <?php foreach ($sample_recipes as $recipe): ?>
                <div class="sample-recipe-card">
                    <div class="recipe-img" style="background-image: url('images/<?php echo $recipe['img']; ?>');"></div>
                    <div class="recipe-details">
                        <h4><?php echo htmlspecialchars($recipe['title']); ?></h4>
                        <p><?php echo htmlspecialchars($recipe['desc']); ?></p>
                        <div class="recipe-meta">
                            <span>**Prep:** <?php echo $recipe['prep']; ?></span>
                            <span>**Cook:** <?php echo $recipe['cook']; ?></span>
                            <span>**Serves:** <?php echo $recipe['servings']; ?></span>
                        </div>
                        <a href="loginregister.php" class="full-recipe-btn">Login to View Full Recipe</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="how-it-works">
        <h2>How it Works</h2>
        <p class="works-tagline">Get started with FlavourTrack in three simple steps!</p>
        <div class="steps-grid">
            <div class="step-card">
                <span class="step-number">1</span>
                <h4>Create Account</h4>
                <p>Sign up in seconds, then set your preferences.</p>
            </div>
            <div class="step-card">
                <span class="step-number">2</span>
                <h4>Add Recipes & Logs</h4>
                <p>Add your existing recipes, create new, or track your food consumption logs.</p>
            </div>
            <div class="step-card">
                <span class="step-number">3</span>
                <h4>Cook & Enjoy</h4>
                <p>Use the system to plan meals, shop, and cook recipes like a pro!</p>
            </div>
        </div>
    </section>

    <section class="cta-footer">
        <h2>Ready to Get Started?</h2>
        <p>Join FlavourTrack today and easily manage all your recipes, manage calories, and more. </p>
        <a href="loginregister.php" class="btn btn-cta">Login to Continue <i class="fas fa-arrow-right"></i></a>
    </section>

    <!-- <section class="demo-credentials">
        <div class="credentials-container">
            <?php foreach ($demo_credentials as $creds): ?>
                <div class="cred-item">
                    <p class="user"><?php echo $creds['user']; ?></p>
                    <p class="pass"><?php echo $creds['pass']; ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </section>-->
 
    <footer>
        <p>© 2025 FlavourTrack. Disclaimer: This is a demo page. Connect with us dive in flavours</p>
        <p><a href="#">Privacy Policy</a> | <a href="#">Terms and Conditions</a> | <a href="#">Support</a></p>
    </footer>

</body>
</html>