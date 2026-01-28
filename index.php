<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

spl_autoload_register(function ($class) {
    $path = __DIR__ . '/' . str_replace('\\', '/', $class) . '.php';
    if (file_exists($path)) {
        require_once $path;
    }
});

use Safari\Animaux\Lion;
use Safari\Animaux\Perroquet;
use Safari\Parc\Enclos;

// 1) Créez un Enclos (capacité 3)
$enclos = new Enclos(3);

// 2) Créez un Lion ("Simba", 150kg)
$lion = new Lion("Simba", 150);

$rio = new Perroquet("Rio", 2);
$jago = new Perroquet("Jago", 3);

// 4) Créez un quatrième animal (au choix) pour tester la limite
$kiki = new Perroquet("Kiki", 1.5);

// 5) Essayez d'ajouter les 4 animaux dans l'enclos (le dernier doit être refusé !)
$enclos->ajouterAnimal($lion);
$enclos->ajouterAnimal($rio);
$enclos->ajouterAnimal($jago);
$enclos->ajouterAnimal($kiki); // doit afficher : "Erreur : Enclos plein !"

// 6) Lancez la visiteGuidee()
$enclos->visiteGuidee();

// 7) Faites tomber le Lion malade puis simulez le soin
$lion->tomberMalade();
$lion->seSoigner();

// 8) Bonus : nettoyer l'enclos
$enclos->entretenir();
