<?php
namespace classe;

class Categorie {
    private $nom;
    public $description;
    public $id;

    public function __construct($nom = '', $desc = '', $id = '') {
        $this->id = $id;
        $this->nom = $nom;
        $this->description = $desc;
    }

    public function getNom() {
        return $this->nom;
    }

    public function setNom($val) {
        $this->nom = $val;
    }
}
?>
