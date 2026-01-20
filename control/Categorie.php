<?php
$racine_path = '../';

// Inclure le modèle de catégorie
require($racine_path . 'model/Categorie.php');

use bd\Categorie;

// Création d'un objet Catégorie BD
$categorieBD = new Categorie();

if (isset($_GET['id'])) {
    // Récupérer la catégorie par son ID
    $categorie = $categorieBD->getCategorie($_GET['id']);

    // Affectation des variables
    $nom_categorie = $categorie->getNom();
    $description_categorie = $categorie->description;
    $titre = $categorie->getNom();




} else {
    header('HTTP/1.0 404 Not Found');
    exit;
}

?>
