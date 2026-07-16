<?php

/**
 * Controller : reçoit la requête (via index.php), demande les données
 * aux Models, puis passe le relais à la Vue correspondante.
 * Ne contient aucun SQL et aucun HTML.
 */
class ArticleController
{
    private ArticleModel $articleModel;
    private CategorieModel $categorieModel;

    public function __construct(PDO $pdo)
    {
        $this->articleModel   = new ArticleModel($pdo);
        $this->categorieModel = new CategorieModel($pdo);
    }

    /**
     * Page d'accueil : liste des articles, filtrable par ?cat=ID
     */
    public function liste(): void
    {
        $catId = isset($_GET['cat']) ? (int)$_GET['cat'] : 0;

        $this->render('article/liste', [
            'categories' => $this->categorieModel->getAll(),
            'articles'   => $this->articleModel->getAll($catId),
            'catId'      => $catId,
            'pageTitle'  => null,
        ]);
    }

    /**
     * Page de détail : ?action=detail&id=ID
     */
    public function detail(): void
    {
        $id      = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $article = $this->articleModel->getById($id);

        if (!$article) {
            header('Location: index.php');
            exit;
        }

        $this->render('article/detail', [
            'categories' => $this->categorieModel->getAll(),
            'article'    => $article,
            'catId'      => (int)$article['categorie'],
            'pageTitle'  => $article['titre'],
        ]);
    }

    /**
     * Assemble layout (header/footer) + vue, avec les données fournies.
     */
    private function render(string $view, array $data = []): void
    {
        extract($data);

        require __DIR__ . '/../views/layout/header.php';
        require __DIR__ . '/../views/' . $view . '.php';
        require __DIR__ . '/../views/layout/footer.php';
    }
}
