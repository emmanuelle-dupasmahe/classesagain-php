<?php
class Instrument {
    protected $nom;

    public function jouer(): void {
        echo "🎵 " . $this->nom . " joue de la musique...<br>";
    }
}
    
