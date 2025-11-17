<?php
    class Portefeuille {
    private $proprietaire;
    private $argentDisponible;
    
    public function __construct($proprietaire, $argentInitial){
        $this->proprietaire = $proprietaire;
        $this->argentDisponible = max(0, $argentInitial);
        echo"👛 Portefeuille créé pour ". $this->proprietaire." avec ".$this->argentDisponible." € <br>";
    }
     public function getArgent()  {
        return $this->argentDisponible;
    }
    public function ajouterArgent($montant) {
        if ($montant > 0) {
            $this->argentDisponible += $montant;
            echo "✅ Ajout de ".$montant." € (Nouveau solde : " .$this->argentDisponible. " €) <br>";
        } else {
            echo "❌ Montant invalide ! Impossible d'ajouter ".$montant. " € <br>";
        }

    }
    public function retirerArgent($montant) {
        if ($montant <= 0) {
            echo "❌ Montant invalide ! Impossible de retirer ".$montant." € <br>";
            return;
        }
        if ($montant <= $this->argentDisponible) {
            $this->argentDisponible -= $montant;
            echo "✅ Retrait de ".$montant." € (Nouveau solde : ".$this->argentDisponible. " €) <br>";
        } else {
            echo "❌ Fonds insuffisants ! Solde actuel: ".$this->argentDisponible." €. Montant demandé: ".$montant. " € <br>";
        }
    }
}
$monPortefeuille = new Portefeuille("Emmanuelle", 100.0);
echo "Solde initial : ".$monPortefeuille->getArgent()." € <br>";
$monPortefeuille->ajouterArgent(50.0);
$monPortefeuille->retirerArgent(20.0);

$monPortefeuille->retirerArgent(500.0);
$monPortefeuille->ajouterArgent(-20.0);

echo "Solde final pour Emmanuelle : ".$monPortefeuille->getArgent()." € <br>";
?>
