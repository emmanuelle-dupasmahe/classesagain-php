<?php
    class CompteBancaire {
    public $titulaire;
    public $solde;
    public function __construct($titulaire, $soldeInitial){
        $this->titulaire = $titulaire;
        $this->solde = $soldeInitial;
        echo"✅ Compte créé pour ". $this->titulaire." avec ".$this->soldeInitial." €";
    }
    public function deposer($montant) {
        $this->solde=
        echo "💰 Dépôt de ". $this->montant." €"; 
    }
    
    }