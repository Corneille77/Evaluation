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

    public function seSoigner(): void
    {
        $this->estMalade = false;
    }

    public function crier(): void
    {
        echo "L'animal crie.\n";
    }

    public function getNom(): string
    {
        return $this->nom;
    }
}
