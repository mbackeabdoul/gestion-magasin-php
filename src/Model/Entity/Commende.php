<?php
// CREATE TABLE commande (
//     id  SERIAL PRIMARY KEY,
//     client_id INTEGER NOT NULL REFERENCES client(id) ON DELETE RESTRICT,
//     date_creation TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
//     montant_total  NUMERIC(12,2) NOT NULL DEFAULT 0,
//     mode_reglement VARCHAR(20) NOT NULL,
//     montant_verse NUMERIC(12,2) NOT NULL DEFAULT 0,
//     CONSTRAINT check_commande_total CHECK (montant_total >= 0),
//     CONSTRAINT check_commande_verse CHECK (montant_verse >= 0),
//     CONSTRAINT check_commande_mode CHECK (mode_reglement IN ('Wave', 'Orange Money', 'Especes'))
// );

class Commande
{
    private ?int $id;
    private int $clientId;
    private string $dateCreation;
    private float $montantTotal;
    private string $modeReglement;
    private float $montantVerse;
    public function __construct(int $clientId, float $montantTotal = 0, float $montantVerse = 0, ?string $dateCreation = null, ?int $id = null)
    {
        $this->id = $id;
        $this->clientId = $clientId;
        $this->montantTotal = $montantTotal;
        $this->montantVerse = $montantVerse;
        if ($dateCreation === null) {
            $this->dateCreation = date('Y-m-d H:i:s');
        } else {
            $this->dateCreation = $dateCreation;
        }
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getClientId(): int
    {
        return $this->clientId;
    }

    public function getDateCreation(): string
    {
        return $this->dateCreation;
    }

    public function getMontantTotal(): float {
        return $this->montantTotal;
    }

    public function getModeReglement(): string{
        return $this->modeReglement;
    }

    public function getMontantVerse(): float{
        return $this->montantVerse;
    }

    public function estSoldee(): bool {
        return $this->montantVerse >= $this->montantTotal;
    }
}