<?php
    class CompteBancaire {
    public $titulaire;
    public $solde;
    public function __construct($titulaire, $soldeInitial){
        $this->titulaire = $titulaire;
        $this->solde = $soldeInitial;
        echo"✅ Compte créé pour ". $this->titulaire." avec ".$this->solde." € <br>";
    }
    public function deposer($montant) {
        $this->solde += $montant;
        echo "💰 Dépôt de ". $montant." €"; 
    }
    public function afficherSolde() {
        echo "💰 Solde de ".$this->titulaire." : ".$this->solde." € <br>";
    }
    
    }

    $CompteJean = new CompteBancaire("Jean", 1000);
    $CompteMarie = new CompteBancaire("Marie", 2000);
    
    $CompteJean->deposer(200);
    $CompteJean->afficherSolde();

    $CompteMarie->deposer(200);
    $CompteMarie->afficherSolde();
    ?>


