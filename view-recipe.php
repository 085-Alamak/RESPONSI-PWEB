<?php
require_once __DIR__ . '/includes/functions.php';

$baseUrl = '';
$id = $_GET['id'] ?? '';
$recipe = $id !== '' ? getRecipeById($id) : null;

if (!$recipe) {
    http_response_code(404);
    $pageTitle = 'Recipe not found';
    require __DIR__ . '/includes/header.php';
    echo '<section class="empty-state"><h1>Recipe not found</h1><p>This recipe may have been removed.</p>';
    echo '<a href="index.php" class="btn btn-primary">Back to recipes</a></section>';
    require __DIR__ . '/includes/footer.php';
    exit;
}

$pageTitle = $recipe['title'];
require __DIR__ . '/includes/header.php';
?>

<article class="recipe-detail">
    <a href="index.php" class="back-link">← Back to recipes</a>

    <div class="recipe-detail-header">
        <?php if (!empty($recipe['image'])): ?>
            <div class="recipe-detail-image">
                <img src="<?= e($recipe['image']) ?>" alt="<?= e($recipe['title']) ?>"
                     onerror="this.parentElement.style.display='none';">
            </div>
        <?php endif; ?>

        <div class="recipe-detail-info">
            <span class="badge"><?= e($recipe['category']) ?></span>
            <h1><?= e($recipe['title']) ?></h1>
            <?php if (!empty($recipe['description'])): ?>
                <p class="muted"><?= e($recipe['description']) ?></p>
            <?php endif; ?>
            <div class="recipe-meta">
                <?php if (!empty($recipe['prepTime'])): ?>
                    <span>⏱ <?= (int)$recipe['prepTime'] ?> min prep</span>
                <?php endif; ?>
                <?php if (!empty($recipe['servings'])): ?>
                    <span>🍽 <?= (int)$recipe['servings'] ?> servings</span>
                <?php endif; ?>
            </div>

            <div class="recipe-detail-actions">
                <a href="edit-recipe.php?id=<?= urlencode($recipe['id']) ?>" class="btn btn-ghost">Edit</a>
                <form method="post" action="delete-recipe.php" class="inline-form"
                      data-confirm="Delete this recipe? This can't be undone.">
                    <input type="hidden" name="id" value="<?= e($recipe['id']) ?>">
                    <button type="submit" class="btn btn-danger">Delete</button>
                </form>
            </div>
        </div>
    </div>

    <div class="recipe-detail-body">
        <section class="recipe-section">
            <h2>Ingredients</h2>
            <?php if (!empty($recipe['ingredients'])): ?>
                <ul class="ingredient-list">
                    <?php foreach ($recipe['ingredients'] as $ingredient): ?>
                        <li><?= e($ingredient) ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p class="muted">No ingredients listed.</p>
            <?php endif; ?>
        </section>

        <section class="recipe-section">
            <h2>Steps</h2>
            <?php if (!empty($recipe['steps'])): ?>
                <ol class="step-list">
                    <?php foreach ($recipe['steps'] as $step): ?>
                        <li><?= e($step) ?></li>
                    <?php endforeach; ?>
                </ol>
            <?php else: ?>
                <p class="muted">No steps listed.</p>
            <?php endif; ?>
        </section>
    </div>
</article>

<?php require __DIR__ . '/includes/footer.php'; ?>
