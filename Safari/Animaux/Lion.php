<?php

namespace Safari\Animaux;

class Lion extends Animal
{
    private int $niveauAgressivite;

public function __construct(string $nom, float $poids, int $niveauAgressivite = 5)
{
    parent::__construct($nom, $poids);

    if ($niveauAgressivite < 1) $niveauAgressivite = 1;
    if ($niveauAgressivite > 10) $niveauAgressivite = 10;

    $this->niveauAgressivite = $niveauAgressivite;
}


    public function crier(): void
    {
        echo "ROAAAAR ! {$this->nom} rugit férocement.\n";
    }

    public function chasser(): void
    {
        echo "Le lion part en chasse.\n";
    }
}
