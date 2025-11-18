<?php
trait Attaquant {
    public function infliger($cible) {
        $degats = $this->attaque;
        echo "⚔️ ".$this->nom. " attaque ".$cible->nom." et inflige ".$degats." dégâts !<br>";
        $cible->recevoirDegats($degats);
    }
}

abstract class Personnage {
    
    private static int $totalPersonnages = 0;
    
    
    protected string $nom;
    protected int $vie;
    protected int $attaque;
    
    
    private bool $estVivant = true;

    
    public function __construct($nom,  $vie, $attaque) {
        
        self::$totalPersonnages++;
        
        
        $this->nom = $nom;
        $this->vie = $vie;
        $this->attaque = $attaque;
        
       
        echo " ".$this->nom." entre dans l'arène ! (Vie : ".$this->vie.", Attaque : ".$this->attaque.")<br>";
    }

    public function recevoirDegats(int $degats) {
        
        $this->vie -= $degats;

        if ($this->vie <= 0) {
            $this->vie = 0; 
            $this->estVivant = false;
            echo "💀 ".$this->nom." est KO !<br>";
        } else {
            echo "💔 ".$this->nom." a ".$this->vie." Point de Vie restants. <br>";
        }
    }
    public function getEstVivant(){
        return $this->estVivant;
    }

   
    public function __toString(){
        return $this->nom;
    }

    
    public static function getTotalPersonnages(){
        return self::$totalPersonnages;
    }
    
    
    abstract public function crier();
}

class Guerrier extends Personnage {
    use Attaquant;
    
    
    public function __construct($nom) {
        parent::__construct($nom, 100, 20);
    }
    
    
    public function crier() {
        echo "🗡️ ".$this->nom." crie : POUR L'HONNEUR ! <br>";
    }
}



class Mage extends Personnage {
    use Attaquant;
    
    
    public function __construct($nom) {
        parent::__construct($nom, 70, 35);
    }
    
    
    public function crier() {
        echo "🔮 ".$this->nom." crie : PAR LA MAGIE ! <br>";
    }

    
    public function sortSpecial(Personnage $cible) {
        $degats = 50;
        echo "✨ ".$this->nom." lance BOULE DE FEU ! 💥 (Dégâts fixes: ".$degats.")<br>";
        $cible->recevoirDegats($degats);
    }
}



class Archer extends Personnage {
    use Attaquant;
    
   
    public function __construct($nom) {
        parent::__construct($nom, 80, 25);
    }
    
    
    public function crier(){
        echo "🏹 ".$this->nom." crie : TIR MORTEL ! <br>";
    }
}

class Arene {
    
    public function combat(Personnage $perso1, Personnage $perso2): ?Personnage {
        echo  " <br>DÉBUT DU COMBAT <br><br>";
        echo "<br>⚔️ COMBAT : ".$perso1. " VS ".$perso2."<br><br>";
        
        
        $perso1->crier();
        $perso2->crier();
        
        $attaquant = $perso1;
        $defenseur = $perso2;
        $tour = 1;

        
        while ($perso1->getEstVivant() && $perso2->getEstVivant()) {
            echo "<br> TOUR ".$tour."<br><br>";
            
            if (in_array(Attaquant::class, class_uses($attaquant))) {
                $attaquant->infliger($defenseur);
            } else {
                echo "⚠️ ".$attaquant." ne peut pas attaquer !<br>";
            }
            
            
            if (!$defenseur->getEstVivant()) {
                break; 
            }
            
            
            $temp = $attaquant;
            $attaquant = $defenseur;
            $defenseur = $temp;
            
            $tour++;
        }

        echo "<br>FIN DU COMBAT <br><br>";

        
        if ($perso1->getEstVivant()) {
            echo "🏆 ".$perso1." reporte la victoire !<br>";
            return $perso1;
        } elseif ($perso2->getEstVivant()) {
            echo "🏆 ".$perso2." remporte la victoire !<br>";
            return $perso2;
        } else {
            echo "🚫 Double K.O. ?<br>"; 
            return null;
        }
    }
}

echo " DÉBUT DU GRAND TOURNOI <br><br>" ;


$conan = new Guerrier("Conan");
$gandalf = new Mage("Gandalf");
$legolas = new Archer("Legolas");

echo"<br>";


$arene = new Arene();


$gagnant1 = $arene->combat($conan, $gandalf);


if ($gandalf->getEstVivant()) {
    echo "<br>ACTION SPÉCIALE <br><br>";
    $gandalf->sortSpecial($gagnant1 === $conan ? $conan : $gandalf);
    
    if (!$gagnant1->getEstVivant()) {
        $gagnant1 = null; 
        echo "🤯 ".$gandalf." a mis KO ".$conan. " après le combat grâce à son sort spécial !<br>";
        
        $gagnant1 = $gandalf;
    }
}


if ($gagnant1 === $conan && !$conan->getEstVivant()) {
    $participant2 = $gandalf; 
} elseif ($gagnant1 !== null) {
    $participant2 = $gagnant1; 
} else {
    
    $participant2 = $legolas;
    if (!$legolas->getEstVivant()) {
        $participant2 = $conan; 
    }
}

echo "<br>PROCHAIN COMBAT <br>";

$champion = $arene->combat($participant2, $legolas);

echo "<br><br>";


echo "<br>📊 Statistiques du Tournoi<br>";


echo "<br>➡️ Total de personnages créés  : " . Personnage::getTotalPersonnages() ."<br>";

echo "<br>👑 LE CHAMPION FINAL est : ".$champion."<br>";

echo "<br><br>";

?>
