<?php
// Variables attendues (fournies par ArticleController::liste()) :
// $articles, $catId
?>
    <h2 class="page-title">Les dernières actualités</h2>

    <?php if (empty($articles)): ?>
        <p class="empty">Aucun article dans cette catégorie pour le moment.</p>
    <?php endif; ?>

    <?php foreach ($articles as $article): ?>
        <article class="card">
            <div class="card-tag tag-<?= (int)$article['categorie'] ?>"><?= htmlspecialchars($article['libelle']) ?></div>
            <h3><a href="index.php?action=detail&id=<?= (int)$article['id'] ?>"><?= htmlspecialchars($article['titre']) ?></a></h3>
            <p>
                <?php
                    $extrait = mb_substr(strip_tags($article['contenu']), 0, 220);
                    echo htmlspecialchars($extrait) . '...';
                ?>
            </p>
            <div class="card-date"><?= date('d/m/Y', strtotime($article['dateCreation'])) ?></div>
        </article>
    <?php endforeach; ?>
