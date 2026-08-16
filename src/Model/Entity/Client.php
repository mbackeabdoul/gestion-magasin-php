<?php
// CREATE TABLE dette (
//     id  SERIAL PRIMARY KEY,
//     client_id INTEGER NOT NULL REFERENCES client(id)   ON DELETE RESTRICT,
//     commande_id  INTEGER NOT NULL REFERENCES commande(id) ON DELETE RESTRICT,
//     montant_initial  NUMERIC(12,2) NOT NULL,
//     montant_paye NUMERIC(12,2) NOT NULL DEFAULT 0,
//     date_creation  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
//     statut VARCHAR(20) NOT NULL DEFAULT 'NON SOLDEE',
//     CONSTRAINT uq_dette_commande  UNIQUE (commande_id),
//     CONSTRAINT check_dette_initial CHECK (montant_initial >= 0),
//     CONSTRAINT check_dette_paye CHECK (montant_paye >= 0),
//     CONSTRAINT check_dette_statut CHECK (statut IN ('SOLDEE', 'NON SOLDEE'))
// );


class Dette{
    private ?int $id;
    private int $clientId;
    private int $commandeId;
    private float $montantInitial;
    private float $montantPaye;
    private string $dateCreation;
    private string $statut;

    public function __construct(int $clientId, int $commandeId, float $montantInitial, float $montantPaye=0,?string $dateCreation = null, ?string $statut = null, ?int $id = null){
        $this->id = $id;
        $this->clientId = $clientId;
        $this->commandeId = $commandeId;
        $this->montantInitial = $montantInitial;
        $this->montantPaye = $montantPaye;
        if ($dateCreation === null) {
            $this->dateCreation = date('Y-m-d');
        } else {
            $this->dateCreation = $dateCreation;
           }
         if ($statut === null) {
            $this->statut = "NON SOLDEEE";
        } else {
            $this->statut = $statut;
        }
    }

    public function getId():?int{
        return $this->id;
    }

    public function getClientId():int{
        return $this->clientId;
    }

    public function getCommandeId():int{
        return $this->commandeId;
    }

    public function getMontantInitial():float {
        return $this->montantInitial;
    }

    public function getMontantpaye():float{
        return $this->montantPaye;
    }

    public function getDateCreation(): string{
        return $this->dateCreation;
    }

    public function getStatuts():string{
        return $this->statut;
    }
        public function estSoldee(): bool{
        return $this->montantPaye >= $this->montantInitial;
    }
    public function setMontantPaye(float $montantPaye){
    $this->montantPaye = $montantPaye;
}

}