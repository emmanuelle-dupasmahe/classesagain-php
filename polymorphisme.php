<?php
class Instrument {
    protected $nom;

    public function jouer(): void {
        echo "🎵 " . $this->nom . " joue de la musique...<br>";
    }
}
    
class Guitare extends Instrument {
    public function jouer(): void {
        echo "🎸 " . $this->nom . " : GLING GLING GLING ♪<br>";
    }
}

class Piano extends Instrument {
    public function jouer(): void {
        echo "🎹 " . $this->nom . " : PLONK PLONK PLONK ♫<br>";
    }
}

class Batterie extends Instrument {
    public function jouer(): void {
        echo "🥁 " . $this->nom . " : BOOM BOOM CRASH ♪♫<br>";
    }
}

$orchestre = [
    new Guitare("Fender"),
    new Piano("Yamaha"),
    new Batterie("Pearl")
];
echo "<br>";

echo " 🎶 Le concert commence !<br>";
foreach ($orchestre as $instrument) {
    $instrument->jouer();
}

?>

