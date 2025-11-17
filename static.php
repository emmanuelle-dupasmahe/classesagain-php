<?php
class Utilisateur {
    private static $compteur = 0;  
    private $nom;  
    private $id;                 

    public function __construct($nom) {
        self::$compteur++;  
        $this->id = self::$compteur;
        $this->nom = $nom;

        
        echo "✅ Utilisateur ".$this->id. " créé : ".$this->nom."<br>";
    }
    
    public static function getNombreUtilisateurs(): int {
        return self::$compteur;
    }

    public function afficher(): void {
        echo "👤 User ".$this->id." : ".$this->nom."<br>";
    }
}
echo "\n🔢 Nombre d'utilisateurs AVANT création : " . Utilisateur::getNombreUtilisateurs() . "<br><br>";


$user1 = new Utilisateur("Jean");
$user2 = new Utilisateur("Marie");
$user3 = new Utilisateur("Paul");

echo "<br>"; 


echo "🔢 Nombre total d'utilisateurs APRÈS création : " . Utilisateur::getNombreUtilisateurs() . "<br>";

echo "Affichage des utilisateurs <br><br>";

$user1->afficher();
$user2->afficher();
$user3->afficher();

?>