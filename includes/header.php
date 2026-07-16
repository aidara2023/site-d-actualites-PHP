<?php
// $categories et $catId doivent être définis avant l'include (voir index.php / article.php)
if (!isset($categories)) {
    $categories = $pdo->query("SELECT * FROM Categorie ORDER BY id")->fetchAll();
}
if (!isset($catId)) {
    $catId = 0;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= isset($pageTitle) ? htmlspecialchars($pageTitle) . ' — ' : '' ?>Polytech Actu</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<header class="site-header">
    <div class="brand">
        <span class="brand-mark" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M4 4h16v3H4V4zm0 6.5h16v3H4v-3zM4 17h10v3H4v-3z" fill="currentColor"/>
            </svg>
        </span>
        <div>
            <h1>Polytech Actu</h1>
            <p class="tagline">Actualités &amp; vie académique</p>
        </div>
    </div>
</header>

<nav class="main-nav">
    <ul>
        <li><a href="index.php" class="<?= $catId === 0 ? 'active' : '' ?>">Accueil</a></li>
        <?php foreach ($categories as $cat): ?>
            <li>
                <a href="index.php?cat=<?= (int)$cat['id'] ?>"
                   class="<?= $catId === (int)$cat['id'] ? 'active' : '' ?>">
                    <?= htmlspecialchars($cat['libelle']) ?>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
</nav>

<main class="container">
