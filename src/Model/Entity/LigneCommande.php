<?php
// CREATE TABLE ligne_commande (
//     id SERIAL PRIMARY KEY,
//     commande_id INTEGER NOT NULL REFERENCES commande(id) ON DELETE CASCADE,
//     produit_id INTEGER NOT NULL REFERENCES produit(id)  ON DELETE RESTRICT,
//     quantite INTEGER NOT NULL,
//     prix_unitaire  NUMERIC(12,2) NOT NULL,
//     CONSTRAINT check_ligne_commande_qte  CHECK (quantite > 0),
//     CONSTRAINT check_ligne_commande_prix CHECK (prix_unitaire >= 0)
// );
class LigneCommande
{
    private ?int $id;
    private int $commandeId;
    private int $produitId;
    private int $quantite;
    private float $prixUnitaire;
    public function __construct(int $commandeId, int $produitId, int $quantite, float $prixUnitaire, ?int $id = null){
        $this->id = $id;
        $this->commandeId = $commandeId;
        $this->produitId = $produitId;
        $this->quantite = $quantite;
        $this->prixUnitaire = $prixUnitaire;
    }

    public function getId(): ?int{
        return $this->id;
    }
        public function getCommandeId(): int{
        return $this->commandeId;
    }

    public function getProduitId():int{
        return $this->produitId;
    }
    public function getQuantite(): int{
        return $this->quantite;
    }

    public function getPrixUnitaire():float{
        return $this->prixUnitaire;
    }

}