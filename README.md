# Polytech Actu (version MVC)

Site d'actualités en PHP natif + MySQL, structuré selon le modèle **MVC**
(Model - View - Controller), sans framework.

## Architecture

```
actu-app-mvc/
├── index.php                    # Front Controller : point d'entrée unique + routage
├── mglsi_news.sql               # script de création de la base + données de test
├── config/
│   └── config.php                # connexion PDO
├── models/
│   ├── ArticleModel.php           # requêtes SQL sur la table Article
│   └── CategorieModel.php         # requêtes SQL sur la table Categorie
├── controllers/
│   └── ArticleController.php      # logique : appelle les Models, choisit la Vue
├── views/
│   ├── layout/
│   │   ├── header.php              # <head> + header + navigation (partagé)
│   │   └── footer.php              # footer (partagé)
│   └── article/
│       ├── liste.php                # vue : liste des articles
│       └── detail.php               # vue : détail d'un article
└── css/
    └── style.css
```

## Principe

- **Model** (`models/`) : uniquement des requêtes SQL, aucune sortie HTML.
- **View** (`views/`) : uniquement de l'affichage (HTML + PHP minimal pour boucler/afficher), aucune requête SQL.
- **Controller** (`controllers/`) : fait le lien — demande les données aux Models, les transmet aux Views. Aucun SQL, aucun HTML.
- **Front Controller** (`index.php`) : point d'entrée unique, qui route vers la bonne action du controller selon le paramètre `?action=`.

## Routes disponibles

| URL                              | Action                                   |
|-----------------------------------|-------------------------------------------|
| `index.php`                       | Liste de tous les articles                |
| `index.php?cat=2`                 | Liste des articles filtrés par catégorie  |
| `index.php?action=detail&id=3`    | Détail de l'article n°3                   |

## Installation

1. Importer `mglsi_news.sql` dans MySQL/MariaDB (via phpMyAdmin ou `mysql -u root -p < mglsi_news.sql`).
2. Si besoin, créer l'utilisateur manuellement :
   ```sql
   CREATE USER IF NOT EXISTS 'mglsi_user'@'localhost' IDENTIFIED BY 'passer';
   GRANT ALL PRIVILEGES ON mglsi_news.* TO 'mglsi_user'@'localhost';
   FLUSH PRIVILEGES;
   ```
3. Placer le dossier dans `htdocs/` (XAMPP) ou `www/` (WAMP).
4. Ouvrir `http://localhost/actu-app-mvc/`.

## Configuration

Les identifiants de connexion à la base se trouvent dans `config/config.php`.
