<?php

namespace MonApp\Models;
    
    class User {
        
        private $nom; 
        public function __construct($nom) {
            $this->nom = $nom;
        }
        
        public function afficher(){
            echo "👤 Modèle User : ".$this->nom."<br>"; 
        }
    }

namespace MonApp\Controllers;
    
    class UserController {
        
        public function index() {
            echo "📋 Contrôleur User : Liste des utilisateurs <br>";
        } 
    }
    
    use MonApp\Models\User; 
    use MonApp\Controllers\UserController;
    
    
    echo "🚀 Test 1 : Utilisation des chemins complets <br>";

    $user = new \MonApp\Models\User("Jean");
    $controller = new \MonApp\Controllers\UserController();

    $user->afficher();
    $controller->index();

    echo "<br>" . str_repeat('─', 40) . "<br>";

    echo "✨ Test 2 : Utilisation des instructions 'use'<br>";


    $user2 = new User("Marie");
    $controller2 = new UserController();
    
    $user2->afficher();
    $controller2->index();

?>