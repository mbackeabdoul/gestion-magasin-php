<?php
// CREATE TABLE paiement (
//     id SERIAL PRIMARY KEY,
//     dette_id INTEGER NOT NULL REFERENCES dette(id) ON DELETE CASCADE,
//     montant_verse  NUMERIC(12,2) NOT NULL,
//     mode_paiement  VARCHAR(20) NOT NULL,
//     date_versement TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
//     CONSTRAINT check_paiement_montant CHECK (montant_verse > 0),
//     CONSTRAINT check_paiement_mode CHECK (mode_paiement IN ('Wave', 'Orange Money', 'Especes', 'Virement'))
// );
class Paiement{
    private ?int $id;
    private int $detteId;
    private float $montantVerse;
    private string $modePaiement;
    private string $dateVersement;
    public function __construct(int $detteId, float $montantVerse,string $modePaiement,?string $dateVersement = null, ?int $id = null){
        if ($montantVerse <= 0) {
            throw new Exception("Le montant verse ca doit etr positif");
        }
        $modesValides = ['Wave','Orange Money','Especes','Virement'];
        if (!in_array($modePaiement, $modesValides)) {
            throw new Exception("Mode de payment pas valide");
        }
        $this->id = $id;
        $this->detteId = $detteId;
        $this->montantVerse = $montantVerse;
        $this->modePaiement = $modePaiement;
        if ($dateVersement == null){
            $this->dateVersement = date('Y-m-d H:i:s');
        } else {
            $this->dateVersement = $dateVersement;
        }
    }
    public function getId(): ?int{
        return $this->id;
    }
    public function getDetteId():int{
        return $this->detteId;
    }
    public function getMontantVerse(): float{
        return $this->montantVerse;
    }
    public function getModePaiement(): string{
        return $this->modePaiement;
    }
 public function getDateVersement(): string{
        return $this->dateVersement;
    }
}