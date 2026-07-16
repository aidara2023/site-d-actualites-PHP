<?php
require 'includes/db.php';

$categories = $pdo->query("SELECT * FROM Categorie ORDER BY id")->fetchAll();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $pdo->prepare(
    "SELECT a.*, c.libelle
     FROM Article a
     JOIN Categorie c ON a.categorie = c.id
     WHERE a.id = :id"
);
$stmt->execute(['id' => $id]);
$article = $stmt->fetch();

if (!$article) {
    header('Location: index.php');
    exit;
}

$catId     = (int)$article['categorie']; // pour surligner la bonne catégorie dans le menu
$pageTitle = $article['titre'];

require 'includes/header.php';
?>
    <a href="index.php" class="back-link">&larr; Retour aux actualités</a>

    <article class="card card-full">
        <div class="card-tag tag-<?= (int)$article['categorie'] ?>"><?= htmlspecialchars($article['libelle']) ?></div>
        <h2><?= htmlspecialchars($article['titre']) ?></h2>
        <div class="card-date">Publié le <?= date('d/m/Y à H:i', strtotime($article['dateCreation'])) ?></div>
        <p><?= nl2br(htmlspecialchars($article['contenu'])) ?></p>
    </article>

<?php require 'includes/footer.php'; ?>
