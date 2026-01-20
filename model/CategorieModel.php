<?php

require_once 'GestionBD.php';  // Inclure le fichier de connexion à la base de données

class UserModel
{

    private $conn;

    public function __construct($db)
    {
        $this->conn = $db;
    }
    // Récupérer un utilisateur par son ID
    public function getUserById($userId)
    {
        // Préparer la requête pour récupérer l'utilisateur par son ID
        $query = "SELECT * FROM UserB WHERE id_user = :userId";

        // Préparer l'exécution de la requête
        $stmt = $this->conn->prepare($query);

        // Lier le paramètre à la requête
        $stmt->bindParam(':userId', $userId);

        // Exécuter la requête
        $stmt->execute();

        // Récupérer le résultat de la requête et le retourner
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Récupérer tous les utilisateurs
    public function getAllUsers()
    {
        $query = "SELECT * FROM userB";  // Sélectionner tous les utilisateurs de la table userB
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Ajouter un utilisateur
 // Ajouter un utilisateur avec vérification d'unicité de l'email
 public function addUser($nom, $email, $mot_de_passe, $role) {
    // Vérifier si l'email existe déjà
    $query_check = "SELECT id_user FROM userB WHERE email = :email";
    $stmt_check = $this->conn->prepare($query_check);
    $stmt_check->execute([':email' => $email]);

    if ($stmt_check->fetch()) {
        return "Erreur : Cet email est déjà utilisé.";
    }

    // Insérer l'utilisateur
    $query = "INSERT INTO userB (nom, email, mot_de_passe, role) VALUES (:nom, :email, :mot_de_passe, :role)";
    $stmt = $this->conn->prepare($query);
    
    return $stmt->execute([
        ':nom' => $nom,
        ':email' => $email,
        ':mot_de_passe' => $mot_de_passe,
        ':role' => $role
    ]);
}




    // Supprimer un utilisateur
    public function deleteUser($id_user)
    {
        $query = "DELETE FROM userB WHERE id_user = :id_user";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id_user', $id_user);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Modifier un utilisateur
    public function updateUser($id_user, $nom, $email, $mot_de_passe, $role)
    {
        $query = "UPDATE userB SET nom = :nom, email = :email, mot_de_passe = :mot_de_passe, role = :role WHERE id_user = :id_user";
        $stmt = $this->conn->prepare($query);

        // Bind des valeurs aux paramètres
        $stmt->bindParam(':id_user', $id_user);
        $stmt->bindParam(':nom', $nom);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':mot_de_passe', $mot_de_passe);
        $stmt->bindParam(':role', $role);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }
}

?>