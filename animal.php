<?php
    class Animal {
    protected $nom;
    
    public function __construct(string $nom) {
        $this->nom = $nom;
        echo "🧬 Un nouvel animal est né : " . $this->nom . "<br>";
    }
    
    public function manger() {
        echo "🍖 " . $this->nom . " mange...<br>";
    }

    public function dormir() {
        echo "😴 " . $this->nom . " dort... Zzz<br>";
    }
}

    class Chien extends Animal {
    
    public function aboyer() {
        echo "🐕 " . $this->nom . " : WOOF WOOF !<br>";
    }
}

    class Chat extends Animal {
    
    public function miauler() {
        echo " 🐈" . $this->nom . " : Miaou ! Miaou !<br>";
    }

}

    class Oiseau extends Animal {
    
    public function voler() {
        echo " 🦅 " . $this->nom . " : vole dans le ciel !<br>";
    }
    
}
$rex = new Chien("Rex");
$minou = new Chat("Minou");
$tweety = new Oiseau("Tweety");

$rex->aboyer();
$rex->manger();
$rex->dormir();
$minou->miauler();
$minou->manger();
$minou->dormir();
$tweety->voler();
$tweety->manger();
$tweety->dormir();