<?php
require 'includes/db.php';

// Liste des catégories pour le menu
$categories = $pdo->query("SELECT * FROM Categorie ORDER BY id")->fetchAll();

// Catégorie sélectionnée dans l'URL (?cat=1), 0 = toutes
$catId = isset($_GET['cat']) ? (int)$_GET['cat'] : 0;

if ($catId > 0) {
    $stmt = $pdo->prepare(
        "SELECT a.*, c.libelle
         FROM Article a
         JOIN Categorie c ON a.categorie = c.id
         WHERE a.categorie = :cat
         ORDER BY a.dateCreation DESC"
    );
    $stmt->execute(['cat' => $catId]);
} else {
    $stmt = $pdo->query(
        "SELECT a.*, c.libelle
         FROM Article a
         JOIN Categorie c ON a.categorie = c.id
         ORDER BY a.dateCreation DESC"
    );
}
$articles = $stmt->fetchAll();

require 'includes/header.php';
?>
    <h2 class="page-title">Les dernières actualités</h2>

    <?php if (empty($articles)): ?>
        <p class="empty">Aucun article dans cette catégorie pour le moment.</p>
    <?php endif; ?>

    <?php foreach ($articles as $article): ?>
        <article class="card">
            <div class="card-tag tag-<?= (int)$article['categorie'] ?>"><?= htmlspecialchars($article['libelle']) ?></div>
            <h3><a href="article.php?id=<?= (int)$article['id'] ?>"><?= htmlspecialchars($article['titre']) ?></a></h3>
            <p>
                <?php
                    $extrait = mb_substr(strip_tags($article['contenu']), 0, 220);
                    echo htmlspecialchars($extrait) . '...';
                ?>
            </p>
            <div class="card-date"><?= date('d/m/Y', strtotime($article['dateCreation'])) ?></div>
        </article>
    <?php endforeach; ?>

<?php require 'includes/footer.php'; ?>
