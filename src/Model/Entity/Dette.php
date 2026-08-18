<?php

class Dette{
    private ?int $id;
    private Client $client;
    private Commande $commande;
    private float $montantInitial;
    private float $montantPaye;
    private string $dateCreation;
    private string $statut;

    public function __construct(Client $client, Commande $commande, float $montantInitial, float $montantPaye = 0, ?string $dateCreation = null, ?string $statut = null, ?int $id = null){
        $this->id = $id;
        $this->client = $client;
        $this->commande = $commande;
        $this->montantInitial = $montantInitial;
        $this->montantPaye = $montantPaye;
        if ($dateCreation === null) {
            $this->dateCreation = date('Y-m-d');
        } else {
            $this->dateCreation = $dateCreation;
        }
        if ($statut === null) {
            $this->statut = "NON SOLDEE";
        } else {
            $this->statut = $statut;
        }
    }

    public function getId(): ?int{
        return $this->id;
    }

    public function getClient():Client{
        return $this->client;
    }

    public function getCommande(): Commande{
        return $this->commande;
    }

    public function getMontantInitial(): float{
        return $this->montantInitial;
    }

    public function getMontantPaye(): float{
        return $this->montantPaye;
    }

    public function getDateCreation(): string {
        return $this->dateCreation;
    }

    public function getStatut(): string{
        return $this->statut;
    }

    public function estSoldee(): bool{
        return $this->montantPaye >= $this->montantInitial;
    }

    public function setMontantPaye(float $montantPaye): void {
        $this->montantPaye = $montantPaye;
    }
}