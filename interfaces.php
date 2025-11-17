<?php
interface PaymentInterface {
    public function payer($montant);
    public function rembourser($montant);
}

class CarteBancaire implements PaymentInterface {
    private $numero;
    
    public function __construct($numero) {
        $this->numero = $numero;
    }
    
    public function payer($montant){
        $derniersChiffres = substr($this->numero, -4);
        return "💳 Paiement de ".$montant." € par carte bancaire ".$derniersChiffres."<br>";
    }

    public function rembourser($montant){
        return "💳 Remboursement de ".$montant." € sur la carte <br>";
    }
}

class PayPal implements PaymentInterface {
    private $email;

    public function __construct($email) {
        $this->email = $email;
    }
    
    public function payer($montant){
        return "🅿️ Paiement PayPal de ".$montant." € via ".$this->email."<br>";
    }

    public function rembourser($montant){
        return "🅿️ Remboursement PayPal de ".$montant." €<br>";
    }
}

class Crypto  implements PaymentInterface {
    private $wallet;

    public function __construct($wallet) {
        $this->wallet = $wallet;
    }
    
    public function payer($montant){
        $huitPremiers = substr($this->wallet, 0, 8);
        return "₿ Paiement crypto de ".$montant." € depuis wallet ".$huitPremiers."<br>";
    }

    public function rembourser($montant){
        return " ₿ Remboursement crypto de ".$montant."€<br>";
    }
}

function traiterPaiement(PaymentInterface $methode, $montant) {
    echo "🛒 COMMANDE : ".$montant." €<br>";
    
    $resultat = $methode->payer($montant);
    echo $resultat . "<br>";
    
    echo "<br><br>";
}

$carteBancaire = new CarteBancaire("1234567812345678");
$payPal = new PayPal("jean@email.com");
$crypto = new Crypto("1A2B3C4D5E6F7G8H9I");

traiterPaiement($carteBancaire, 49);
traiterPaiement($payPal, 49);
traiterPaiement($crypto, 49);

