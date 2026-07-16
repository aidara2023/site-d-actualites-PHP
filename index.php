<?php

/**
 * Front Controller.
 * Toutes les requêtes passent par ce fichier, qui charge la config,
 * les models, les controllers, puis déclenche l'action demandée
 * via le paramètre ?action=...
 *
 * Routes disponibles :
 *   index.php                    -> liste des articles
 *   index.php?cat=2              -> liste filtrée par catégorie
 *   index.php?action=detail&id=3 -> détail d'un article
 */

require_once __DIR__ . '/config/config.php';

require_once __DIR__ . '/models/CategorieModel.php';
require_once __DIR__ . '/models/ArticleModel.php';

require_once __DIR__ . '/controllers/ArticleController.php';

$action     = $_GET['action'] ?? 'liste';
$controller = new ArticleController($pdo);

switch ($action) {
    case 'detail':
        $controller->detail();
        break;

    case 'liste':
    default:
        $controller->liste();
        break;
}
