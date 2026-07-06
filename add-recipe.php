<?php
require_once __DIR__ . '/includes/functions.php';

$baseUrl = '';
$pageTitle = 'Add a new recipe';
$errors = [];

$form = [
    'title' => '',
    'category' => 'Dinner',
    'image' => '',
    'description' => '',
    'prepTime' => '',
    'servings' => '',
    'ingredients' => '',
    'steps' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($form as $key => $default) {
        $form[$key] = trim($_POST[$key] ?? $default);
    }

    if ($form['title'] === '') {
        $errors[] = 'Recipe title is required.';
    }
    if (!in_array($form['category'], CATEGORIES, true)) {
        $errors[] = 'Please choose a valid category.';
    }
    if ($form['ingredients'] === '') {
        $errors[] = 'Please add at least one ingredient.';
    }
    if ($form['steps'] === '') {
        $errors[] = 'Please add at least one step.';
    }
    if ($form['prepTime'] !== '' && !ctype_digit($form['prepTime'])) {
        $errors[] = 'Prep time must be a whole number of minutes.';
    }
    if ($form['servings'] !== '' && !ctype_digit($form['servings'])) {
        $errors[] = 'Servings must be a whole number.';
    }

    if (empty($errors)) {
        $recipes = getRecipes();

        $recipes[] = [
            'id' => generateId(),
            'title' => $form['title'],
            'category' => $form['category'],
            'image' => $form['image'],
            'description' => $form['description'],
            'prepTime' => $form['prepTime'] !== '' ? (int)$form['prepTime'] : null,
            'servings' => $form['servings'] !== '' ? (int)$form['servings'] : null,
            'ingredients' => linesToArray($form['ingredients']),
            'steps' => linesToArray($form['steps']),
            'createdAt' => time(),
        ];

        saveRecipes($recipes);
        redirect('index.php');
    }
}

require __DIR__ . '/includes/header.php';
?>

<section class="form-page">
    <h1>Add a new recipe</h1>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= e($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post" action="add-recipe.php" class="recipe-form" novalidate>
        <div class="form-group">
            <label for="title">Recipe title</label>
            <input type="text" id="title" name="title" value="<?= e($form['title']) ?>" placeholder="e.g. Grandma's chicken soup" required>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="category">Category</label>
                <select id="category" name="category">
                    <?php foreach (CATEGORIES as $category): ?>
                        <option value="<?= e($category) ?>" <?= $form['category'] === $category ? 'selected' : '' ?>>
                            <?= e($category) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="image">Image URL (optional)</label>
                <input type="url" id="image" name="image" value="<?= e($form['image']) ?>" placeholder="https://...">
            </div>
        </div>

        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="3" placeholder="A short description of your dish"><?= e($form['description']) ?></textarea>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="prepTime">Prep time (minutes)</label>
                <input type="number" min="0" id="prepTime" name="prepTime" value="<?= e($form['prepTime']) ?>">
            </div>

            <div class="form-group">
                <label for="servings">Servings</label>
                <input type="number" min="0" id="servings" name="servings" value="<?= e($form['servings']) ?>">
            </div>
        </div>

        <div class="form-group">
            <label for="ingredients">Ingredients (one per line)</label>
            <textarea id="ingredients" name="ingredients" rows="6" placeholder="2 cups flour&#10;1 tsp salt&#10;3 eggs"><?= e($form['ingredients']) ?></textarea>
        </div>

        <div class="form-group">
            <label for="steps">Steps (one per line)</label>
            <textarea id="steps" name="steps" rows="6" placeholder="Preheat the oven&#10;Mix the dry ingredients&#10;Bake for 20 minutes"><?= e($form['steps']) ?></textarea>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Save recipe</button>
            <a href="index.php" class="btn btn-ghost">Cancel</a>
        </div>
    </form>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
