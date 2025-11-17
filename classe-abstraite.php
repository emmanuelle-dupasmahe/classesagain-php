<?php
abstract class Forme {
    protected $nom;

    public function __construct($nom) {
        $this->nom = $nom;
    }

    // Méthode ABSTRAITE : pas de code, juste la signature
    abstract public function calculerAire();

    // Méthode NORMALE : peut avoir du code
    public function afficher() {
        echo "Forme : $this->nom <br>";
        echo "Aire : " . $this->calculerAire() . "<br>";
    }
}

class Cercle extends Forme {
    private $rayon;
    public function __construct($rayon) {
        parent::__construct("Cercle");
        $this->rayon = $rayon;
    }
    public function calculerAire(){
    return pi() * $this->rayon * $this->rayon;
    }
}
class Rectangle extends Forme {
    private $largeur;
    private $hauteur;
    public function __construct($largeur, $hauteur) {
    parent::__construct("Rectangle");
    $this->largeur = $largeur;
    $this->hauteur = $hauteur;
}
    public function calculerAire() {
    return  $this->largeur * $this->hauteur;
    }
}

$cercle = new Cercle(5);
echo "Création d'un cercle avec rayon = 5 <br>";
$rectangle = new Rectangle(10, 20); 
echo "Création d'un rectangle avec largeur = 10 et hauteur = 20<br><br>";  

$cercle->afficher();
$rectangle->afficher();

$forme = new Forme("test");