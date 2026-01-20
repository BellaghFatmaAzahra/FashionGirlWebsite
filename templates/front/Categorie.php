<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des utilisateurs</title>
</head>
<body>

<h2>Liste des utilisateurs</h2>

<?php if (!empty($users)): ?>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Email</th>
            <th>Role</th>
            <th>Actions</th>
        </tr>
        <?php foreach ($users as $user): ?>
            <tr>
                <td><?php echo htmlspecialchars($user['id_user']); ?></td>
                <td><?php echo htmlspecialchars($user['nom']); ?></td>
                <td><?php echo htmlspecialchars($user['email']); ?></td>
                <td><?php echo htmlspecialchars($user['role']); ?></td>
                <td>
                    <!-- Lien pour supprimer un utilisateur -->
                    <a href="index.php?action=delete&id_user=<?php echo $user['id_user']; ?>" onclick="return confirm('Voulez-vous vraiment supprimer cet utilisateur ?');">
                        Supprimer
                    </a> | 
                    <!-- Lien pour modifier un utilisateur -->
                    <a href="index.php?action=edit&id_user=<?php echo $user['id_user']; ?>">Modifier</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php else: ?>
    <p>Aucun utilisateur trouvé.</p>
<?php endif; ?>

<h2>Ajouter un nouvel utilisateur</h2>

<form method="POST" action="index.php">
    <label for="nom">Nom :</label><br>
    <input type="text" id="nom" name="nom" required><br><br>
    
    <label for="email">Email :</label><br>
    <input type="email" id="email" name="email" required><br><br>
    
    <label for="mot_de_passe">Mot de passe :</label><br>
    <input type="password" id="mot_de_passe" name="mot_de_passe" required><br><br>
    
    <label for="role">Rôle :</label><br>
    <select id="role" name="role" required>
        <option value="client">Client</option>
        <option value="administrateur">Administrateur</option>
    </select><br><br>
    
    <input type="submit" name="add_user" value="Ajouter">
</form>

</body>
</html>
