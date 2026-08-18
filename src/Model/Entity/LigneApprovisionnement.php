<?php
// CREATE TABLE ligne_approvisionnement (
//     id SERIAL PRIMARY KEY,
//     approvisionnement_id   INTEGER NOT NULL REFERENCES approvisionnement(id) ON DELETE CASCADE,
//     produit_id  INTEGER NOT NULL REFERENCES produit(id) ON DELETE RESTRICT,
//     quantite_livree INTEGER NOT NULL,
//     cout_achat_unitaire NUMERIC(12,2) NOT NULL,
//     CONSTRAINT check_ligne_appro_qte  CHECK (quantite_livree >= 0),
//     CONSTRAINT check_ligne_appro_cout CHECK (cout_achat_unitaire >= 0)
// );

class LigneApprovisionnement{
    private ?int $id;
    private Approvisionnement $approvisionnement;
    private Produit $produit;
    private int $quantiteLivree;
     private float $coutAchatUnitaire;
    public function __construct(Approvisionnement $approvisionnement, Produit $produit,int $quantiteLivree,float $coutAchatUnitaire, ?int $id = null) {
        $this->id = $id;
        $this->approvisionnement= $approvisionnement;
        $this->produit = $produit;
        $this->quantiteLivree = $quantiteLivree;
        $this->coutAchatUnitaire = $coutAchatUnitaire;
    }

    public function getId(): ?int{
        return $this->id;
    }
      public function getApprovisionnementId(): Approvisionnement{
        return $this->approvisionnement;
    }
 public function getProduitId(): Produit{
        return $this->produit;
    }

    public function getQuantiteLivree(): int{
        return $this->quantiteLivree;
    }
    public function getCoutAchatUnitaire(): float{
        return $this->coutAchatUnitaire;
    }
    public function calculDeSouTotal():float{
        return $this->quantiteLivree * $this->coutAchatUnitaire;
    }
}