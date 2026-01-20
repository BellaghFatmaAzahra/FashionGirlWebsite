<?php

// Activer l'affichage des erreurs pour le débogage
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Inclure le modèle et le contrôleur
require_once __DIR__ . '/../../model/GestionBD.php';
require_once __DIR__ . '/../../control/CategorieController.php'; 

use bd\GestionBD;
use controllers\CategorieController;

// Initialiser la connexion à la base de données
$db = new GestionBD();
$db->connexion(); // Connexion à la BD
$pdo = $db->getConnection(); // Récupération de l'objet PDO

// Vérifier que la connexion est établie
if (!$pdo) {
    die("Erreur de connexion à la base de données.");
}

// Créer une instance du contrôleur des catégories
$categorieController = new CategorieController($pdo);
$categories = $categorieController->getCategories(); // Récupérer les catégories

// Définition du chemin racine
$racine_path = "/~uapv2400392/";

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SweetyGirl Fashion - Accueil</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- CSS personnalisé -->
    <link rel="stylesheet" href="<?= $racine_path ?>templates/front/css/style.css">
</head>

<body>

<header class="bg-pink p-3 shadow">
    <div class="container-fluid d-flex align-items-center justify-content-between">
        
        <!-- Menu burger -->
        <div class="dropdown">
            <button class="btn btn-light border-0" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="fas fa-bars fa-2x"></i>
            </button>
            <ul class="dropdown-menu">
                <?php if (!empty($categories) && is_array($categories)) : ?>
                    <?php foreach ($categories as $categorie) : ?>
                        <li>
                            <a class="dropdown-item" href="<?= $racine_path ?>control/Produit.php?categorie=<?= urlencode($categorie['nom']) ?>">
                                <?= htmlspecialchars($categorie['nom']) ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                <?php else : ?>
                    <li><span class="dropdown-item text-muted">Aucune catégorie disponible</span></li>
                <?php endif; ?>
            </ul>
        </div>

        <!-- Logo centré -->
        <div class="text-center">
            <a href="<?= $racine_path ?>index.php">
                <img src="<?= $racine_path ?>templates/front/images/loloA.png" class="logo-img" alt="Logo">
            </a>
        </div>

        <!-- Icônes à droite -->
        <div>
            <a href="<?= $racine_path ?>control/Panier.php" class="text-white me-3">
                <i class="fas fa-shopping-cart"></i>
            </a>
            <a href="<?= $racine_path ?>control/login.php" class="text-white me-3">
                <i class="fas fa-user"></i>
            </a>
        </div>

    </div>
</header>

<!-- Scripts JS Bootstrap -->
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.min.js"></script>

</body>
</html>
