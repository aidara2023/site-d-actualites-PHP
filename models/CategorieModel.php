<?php

/**
 * Model : toutes les requêtes SQL liées aux catégories passent par ici.
 * Les controllers ne doivent jamais écrire de SQL directement.
 */
class CategorieModel
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Récupère toutes les catégories, triées par id.
     */
    public function getAll(): array
    {
        return $this->pdo->query("SELECT * FROM Categorie ORDER BY id")->fetchAll();
    }
}
