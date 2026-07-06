<?php
require_once __DIR__ . '/includes/functions.php';

$baseUrl = '';
$pageTitle = null;
$recipes = getRecipes();
// Show newest first
usort($recipes, fn($a, $b) => ($b['createdAt'] ?? 0) <=> ($a['createdAt'] ?? 0));

require __DIR__ . '/includes/header.php';
?>

<?php if (empty($recipes)): ?>
    <section class="empty-state">
        <h1>No recipes yet</h1>
        <p>Add your first recipe to start building your cookbook.</p>
        <a href="add-recipe.php" class="btn btn-primary">Add a recipe</a>
    </section>
<?php else: ?>
    <section class="page-heading">
        <h1>Your recipes</h1>
        <p><?= count($recipes) ?> recipe<?= count($recipes) === 1 ? '' : 's' ?> in your cookbook</p>
    </section>

    <div class="recipe-grid">
        <?php foreach ($recipes as $recipe): ?>
            <a class="recipe-card" href="view-recipe.php?id=<?= urlencode($recipe['id']) ?>">
                <div class="recipe-card-image">
                    <?php if (!empty($recipe['image'])): ?>
                        <img src="<?= e($recipe['image']) ?>" alt="<?= e($recipe['title']) ?>" loading="lazy"
                             onerror="this.parentElement.classList.add('no-image'); this.remove();">
                    <?php else: ?>
                        <span class="placeholder-emoji">🍽️</span>
                    <?php endif; ?>
                    <span class="badge"><?= e($recipe['category']) ?></span>
                </div>
                <div class="recipe-card-body">
                    <h2><?= e($recipe['title']) ?></h2>
                    <?php if (!empty($recipe['description'])): ?>
                        <p class="muted"><?= e(mb_strimwidth($recipe['description'], 0, 90, '…')) ?></p>
                    <?php endif; ?>
                    <div class="recipe-meta">
                        <?php if (!empty($recipe['prepTime'])): ?>
                            <span>⏱ <?= (int)$recipe['prepTime'] ?> min</span>
                        <?php endif; ?>
                        <?php if (!empty($recipe['servings'])): ?>
                            <span>🍽 <?= (int)$recipe['servings'] ?> servings</span>
                        <?php endif; ?>
                    </div>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
