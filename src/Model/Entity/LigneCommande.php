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
     private Commande $commande;
    private Produit $produit;
    private int $quantite;
    private float $prixUnitaire;
    public function __construct(Commande $commande, Produit $produit, int $quantite, float $prixUnitaire, ?int $id = null){
        $this->id = $id;
        $this->commande = $commande;
        $this->produit = $produit;
        $this->quantite = $quantite;
        $this->prixUnitaire = $prixUnitaire;
    }

    public function getId():?int{
        return $this->id;
    }
        public function getCommandeId():Commande{
        return $this->commande;
    }

    public function getProduitId():Produit{
        return $this->produit;
    }
    public function getQuantite(): int{
        return $this->quantite;
    }

    public function getPrixUnitaire():float{
        return $this->prixUnitaire;
    }

}