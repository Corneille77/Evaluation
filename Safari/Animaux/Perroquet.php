<?php

namespace Safari\Animaux;

class Perroquet extends Animal
{
    public function crier(): void
    {
        echo "Coco veut un gâteau ! ({$this->nom} siffle).\n";
    }

    public function voler(): void
    {
        echo "Le perroquet s'envole.\n";
    }
}
