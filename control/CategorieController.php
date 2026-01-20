<?php

require_once '../model/CategorieModel.php';  // Inclure le modèle

class UserController {

    private $userModel;

    public function __construct($db) {
        $this->userModel = new UserModel($db);
    }

    // Afficher tous les utilisateurs
    public function showUsers() {
        $users = $this->userModel->getAllUsers();
        include '../../templates/front/Categorie.php';  // Passer les données à la vue
    }

    // Ajouter un utilisateur
    public function addUser($nom, $email, $mot_de_passe, $role) {
        if ($this->userModel->addUser($nom, $email, $mot_de_passe, $role)) {
            echo "Utilisateur ajouté avec succès.";
        } else {
            echo "Échec de l'ajout de l'utilisateur.";
        }
    }

    // Supprimer un utilisateur
    public function deleteUser($id_user) {
        if ($this->userModel->deleteUser($id_user)) {
            echo "Utilisateur supprimé avec succès.";
        } else {
            echo "Échec de la suppression de l'utilisateur.";
        }
    }

    // Modifier un utilisateur
    public function updateUser($id_user, $nom, $email, $mot_de_passe, $role) {
        if ($this->userModel->updateUser($id_user, $nom, $email, $mot_de_passe, $role)) {
            echo "Utilisateur modifié avec succès.";
        } else {
            echo "Échec de la modification de l'utilisateur.";
        }
    }

    // Afficher le formulaire d'édition
    public function showEditForm($userId) {
        // Récupérer les données de l'utilisateur
        $user = $this->userModel->getUserById($userId);
        // Inclure la vue pour modifier l'utilisateur
        include 'editUserView.php';
    }
}

?>
