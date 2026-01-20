<?php
namespace bd;

use \PDO;
require('../class/Categorie.php');
require('GestionBD.php');
use bd\GestionBD;

class Categorie {
    public function listeCategories() {
        // Connexion à la base de données
        $BD = new GestionBD();
        $BD->connexion();

        // Requête pour récupérer les catégories
        $sql = 'SELECT id_categorie, nom FROM categorieB;';
        $stat = $BD->pdo->prepare($sql);
        $stat->setFetchMode(PDO::FETCH_ASSOC); // On récupère les résultats sous forme associative
        $stat->execute();
        $categories = $stat->fetchAll();
        $BD->deconnexion();

        return $categories;
    }

    public function getCategorie($id) {
        // Connexion à la base de données
        $BD = new GestionBD();
        $BD->connexion();

        $sql = 'SELECT id_categorie, nom FROM categorieB WHERE id_categorie = :id;';
        $stat = $BD->pdo->prepare($sql);
        $stat->bindParam(':id', $id, PDO::PARAM_INT);
        $stat->setFetchMode(PDO::FETCH_ASSOC);
        $stat->execute();
        $categorie = $stat->fetch();
        $BD->deconnexion();

        // Vérifier si la catégorie existe
        if (!$categorie) {
            header('HTTP/1.0 404 Not Found');
            exit;
        }

        return $categorie;
    }


}
?>
