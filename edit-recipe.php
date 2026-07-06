<?php
require_once __DIR__ . '/includes/functions.php';

$baseUrl = '';
$id = $_GET['id'] ?? $_POST['id'] ?? '';
$existing = $id !== '' ? getRecipeById($id) : null;

if (!$existing) {
    http_response_code(404);
    $pageTitle = 'Recipe not found';
    require __DIR__ . '/includes/header.php';
    echo '<section class="empty-state"><h1>Recipe not found</h1><p>This recipe may have been removed.</p>';
    echo '<a href="index.php" class="btn btn-primary">Back to recipes</a></section>';
    require __DIR__ . '/includes/footer.php';
    exit;
}

$pageTitle = 'Edit ' . $existing['title'];
$errors = [];

$form = [
    'title' => $existing['title'],
    'category' => $existing['category'],
    'image' => $existing['image'] ?? '',
    'description' => $existing['description'] ?? '',
    'prepTime' => $existing['prepTime'] ?? '',
    'servings' => $existing['servings'] ?? '',
    'ingredients' => implode("\n", $existing['ingredients'] ?? []),
    'steps' => implode("\n", $existing['steps'] ?? []),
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
    if ($form['prepTime'] !== '' && !ctype_digit((string)$form['prepTime'])) {
        $errors[] = 'Prep time must be a whole number of minutes.';
    }
    if ($form['servings'] !== '' && !ctype_digit((string)$form['servings'])) {
        $errors[] = 'Servings must be a whole number.';
    }

    if (empty($errors)) {
        $recipes = getRecipes();
        foreach ($recipes as &$recipe) {
            if ($recipe['id'] === $id) {
                $recipe['title'] = $form['title'];
                $recipe['category'] = $form['category'];
                $recipe['image'] = $form['image'];
                $recipe['description'] = $form['description'];
                $recipe['prepTime'] = $form['prepTime'] !== '' ? (int)$form['prepTime'] : null;
                $recipe['servings'] = $form['servings'] !== '' ? (int)$form['servings'] : null;
                $recipe['ingredients'] = linesToArray($form['ingredients']);
                $recipe['steps'] = linesToArray($form['steps']);
                break;
            }
        }
        unset($recipe);

        saveRecipes($recipes);
        redirect('view-recipe.php?id=' . urlencode($id));
    }
}

require __DIR__ . '/includes/header.php';
?>

<section class="form-page">
    <h1>Edit recipe</h1>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= e($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post" action="edit-recipe.php?id=<?= urlencode($id) ?>" class="recipe-form" novalidate>
        <input type="hidden" name="id" value="<?= e($id) ?>">

        <div class="form-group">
            <label for="title">Recipe title</label>
            <input type="text" id="title" name="title" value="<?= e($form['title']) ?>" required>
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
            <textarea id="description" name="description" rows="3"><?= e($form['description']) ?></textarea>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="prepTime">Prep time (minutes)</label>
                <input type="number" min="0" id="prepTime" name="prepTime" value="<?= e((string)$form['prepTime']) ?>">
            </div>

            <div class="form-group">
                <label for="servings">Servings</label>
                <input type="number" min="0" id="servings" name="servings" value="<?= e((string)$form['servings']) ?>">
            </div>
        </div>

        <div class="form-group">
            <label for="ingredients">Ingredients (one per line)</label>
            <textarea id="ingredients" name="ingredients" rows="6"><?= e($form['ingredients']) ?></textarea>
        </div>

        <div class="form-group">
            <label for="steps">Steps (one per line)</label>
            <textarea id="steps" name="steps" rows="6"><?= e($form['steps']) ?></textarea>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Save changes</button>
            <a href="view-recipe.php?id=<?= urlencode($id) ?>" class="btn btn-ghost">Cancel</a>
        </div>
    </form>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
