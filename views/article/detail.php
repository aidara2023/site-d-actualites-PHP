<?php
// Variable attendue (fournie par ArticleController::detail()) :
// $article
?>
    <a href="index.php" class="back-link">&larr; Retour aux actualités</a>

    <article class="card card-full">
        <div class="card-tag tag-<?= (int)$article['categorie'] ?>"><?= htmlspecialchars($article['libelle']) ?></div>
        <h2><?= htmlspecialchars($article['titre']) ?></h2>
        <div class="card-date">Publié le <?= date('d/m/Y à H:i', strtotime($article['dateCreation'])) ?></div>
        <p><?= nl2br(htmlspecialchars($article['contenu'])) ?></p>
    </article>
