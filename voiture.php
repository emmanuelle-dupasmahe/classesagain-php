
<?php
    class Voiture {
    public $marque;
    public $couleur;
    public $vitesseMax;
    
    
    public function demarrer() {
        echo "🚗 Vrooooom ! La ". $this->marque ." démarre ! <br>"; 
    }
    public function klaxonner() {
        echo "🎺 POUET POUET ! ". $this->couleur."<br>";
    }


}
// Voiture 1 : $ferrari
$ferrari = new Voiture();
$ferrari->marque = "Ferrari";
$ferrari->couleur = "Rouge";
$ferrari->vitesseMax = 320;

// Voiture 2 : $twingo
$twingo = new Voiture();
$twingo->marque = "Renault Twingo";
$twingo->couleur = "Jaune";
$twingo->vitesseMax = 150;

$ferrari->demarrer();
$ferrari->klaxonner();
echo "Vitesse max : " . $ferrari->vitesseMax . " km/h <br>";
$twingo->demarrer();
$twingo->klaxonner();
echo "Vitesse max : " . $twingo->vitesseMax . " km/h <br>";