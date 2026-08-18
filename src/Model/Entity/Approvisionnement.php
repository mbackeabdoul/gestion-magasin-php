<?php
// CREATE TABLE approvisionnement (
//     id SERIAL PRIMARY KEY,
//     fournisseur_id INTEGER NOT NULL REFERENCES fournisseur(id) ON DELETE RESTRICT,
//     date_reception TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
//     statut VARCHAR(20) NOT NULL DEFAULT 'EN COURS',
//     CONSTRAINT check_appro_statut CHECK (statut IN ('EN COURS', 'REÇU'))
// )
class Approvisionnement
{
    private ?int $id;
    private Fournisseur $fournisseur;
    private string $dateReception;
     private string $statut;
    public function __construct(Fournisseur $fournisseur, ?string $dateReception = null, ?string $statut = null, ?int $id = null){
        $this->id = $id;
        $this->fournisseur = $fournisseur;
        if ($dateReception === null) {
            $this->dateReception = date('');
        } else {
            $this->dateReception = $dateReception;
        }
        if ($statut === null) {
            $this->statut = "EN COURS";
        } else {
            $this->statut = $statut;
        }
    }

    public function getId():int{
        return $this->id;
    }

 public function getFournisseurId():Fournisseur{
        return $this->fournisseur;
    }
    public function getDateReception(): string{
        return $this->dateReception;
         }

    public function getStatut(): string{
        return $this->statut;
    }

    public function isRecevoir(): bool{
        return $this->statut === "REÇU";
    }

    public function marquerRecu(): void
    {
        $this->statut = "REÇU";
    }
}