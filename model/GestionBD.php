<?php
// Namespace des classes de la base de donnée
namespace bd;
include('config.php');


use PDO;
use PDOException;

// classe GestionBD comme demandée
class GestionBD
{
	public $pdo;

	public function connexion()
	{
		// Tenter la connexion à la base de données
		try {
			$this->pdo = new \PDO("pgsql:host=" . SERVERNAME . ";port=" . PORT . ";dbname=" . DBNAME, USERNAME, PWD);
			echo "Connexion réussie !"; // Message de succès
		} catch (\PDOException $e) {
			echo "Échec de la connexion : " . $e->getMessage(); // Message d'échec
		}
	}

	public function deconnexion()
	{
		// Faire la déconnexion (optionnel, car PHP ferme automatiquement la connexion à la fin du script)
		$this->pdo = null;
		echo "Déconnexion réussie.";
	}
	public function getConnection() {
        return $this->pdo;
    }
}


$gestionBD = new \bd\GestionBD();
$gestionBD->connexion(); // Affiche "Connexion réussie !" ou "Échec de la connexion : [message d'erreur]"
?>