<?php

/**
 * Model : toutes les requêtes SQL liées aux articles passent par ici.
 */
class ArticleModel
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Récupère les articles, éventuellement filtrés par catégorie.
     * $catId = 0 => tous les articles.
     */
    public function getAll(int $catId = 0): array
    {
        if ($catId > 0) {
            $stmt = $this->pdo->prepare(
                "SELECT a.*, c.libelle
                 FROM Article a
                 JOIN Categorie c ON a.categorie = c.id
                 WHERE a.categorie = :cat
                 ORDER BY a.dateCreation DESC"
            );
            $stmt->execute(['cat' => $catId]);
            return $stmt->fetchAll();
        }

        return $this->pdo->query(
            "SELECT a.*, c.libelle
             FROM Article a
             JOIN Categorie c ON a.categorie = c.id
             ORDER BY a.dateCreation DESC"
        )->fetchAll();
    }

    /**
     * Récupère un article par son id, avec le libellé de sa catégorie.
     * Retourne false si non trouvé.
     */
    public function getById(int $id): array|false
    {
        $stmt = $this->pdo->prepare(
            "SELECT a.*, c.libelle
             FROM Article a
             JOIN Categorie c ON a.categorie = c.id
             WHERE a.id = :id"
        );
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }
}
