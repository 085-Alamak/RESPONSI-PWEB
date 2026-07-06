<?php
require_once __DIR__ . '/includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? '';
    if ($id !== '') {
        $recipes = getRecipes();
        $recipes = array_values(array_filter($recipes, fn($r) => $r['id'] !== $id));
        saveRecipes($recipes);
    }
}

redirect('index.php');
