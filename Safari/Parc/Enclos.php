<?php

namespace Safari\Parc;

use Safari\Animaux\Animal;

class Enclos
{
    private array $animaux = [];
    private int $capaciteMax;
    private string $proprete;

    public function __construct(int $capaciteMax = 5)
    {
        $this->capaciteMax = $capaciteMax;
        $this->proprete = "Propre";
    }

    public function ajouterAnimal(Animal $nouvelAnimal): void
    {
        if (count($this->animaux) >= $this->capaciteMax) {
            echo "Erreur : Enclos plein !\n";
            return;
        }

        $this->animaux[] = $nouvelAnimal;
        $this->proprete = "Sale";

        echo "Bienvenue à {$nouvelAnimal->getNom()} !\n";
    }

    public function entretenir(): void
    {
        echo "Nettoyage en cours...\n";
        $this->proprete = "Propre";
    }

    public function visiteGuidee(): void
    {
        echo "Voici les animaux de l'enclos :\n";

        foreach ($this->animaux as $animal) {
            $animal->crier();
        }
    }
}
