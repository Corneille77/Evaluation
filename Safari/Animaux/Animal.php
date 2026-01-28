<?php

namespace Safari\Animaux;

class Animal
{
    protected string $nom;
    protected float $poids;
    protected bool $estMalade = false;

    public function __construct(string $nom, float $poids)
    {
        $this->nom = $nom;
        $this->poids = $poids;
    }

    public function manger(): void
    {
        echo "L'animal mange.\n";
    }

    public function tomberMalade(): void
{
    $this->estMalade = true;
    echo "{$this->nom} tombe malade...\n";
}

    public function estMalade(): bool
{
    return $this->estMalade;
}


    public function seSoigner(): void
{
    $this->estMalade = false;
    echo "{$this->nom} est soigné.\n";
}


    public function crier(): void
    {
        echo "L'animal crie.\n";
    }

    // Utile pour Enclos (et ça ne casse rien)
    public function getNom(): string
    {
        return $this->nom;
    }
}
