<?php
require_once __DIR__ .'/../../Core/Database.php';
require_once __DIR__ .'/../Entity/Produit.php';

class ProduitRepository{
    private PDO $connexion;
    public function __construct(){
        $db = Database::getInstance();
        $this->connexion = $db->getConnexion();
    }
    private function creeProduitDepuisDonnes(array $donnees):Produit{
        return new Produit(
            $donnees['nom'],
            $donnees['prix_unitaire'],
            $donnees['quantite_stock'],
            $donnees['id']
        );
    }
    public function recupererTousLesProduits(): array{
        $statement = $this->connexion->prepare("SELECT * FROM produit ORDER BY nom ASC");
        $statement->execute();
        $produits = [];
        foreach ($statement->fetchAll() as $donnees) {
        $produits[] = $this->creeProduitDepuisDonnes($donnees);
        }
        return $produits;
    }

    public function recupererProduitParId(int $id):?Produit{
        $statement = $this->connexion->prepare("SELECT * FROM produit WHERE id = ?");
        $statement->execute([$id]);
        $donnees = $statement->fetch();
        if($donnees === false) {
        return null;
        }
        return $this->creeProduitDepuisDonnes($donnees);
    }

}