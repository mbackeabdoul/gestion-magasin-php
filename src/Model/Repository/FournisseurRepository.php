<?php
require_once __DIR__ .'/../../Core/Database.php';
require_once __DIR__ .'/../Entity/Fournisseur.php';
// CREATE TABLE fournisseur (
//     id  SERIAL PRIMARY KEY,
//     nom VARCHAR(150) NOT NULL,
//     telephone VARCHAR(20)  NOT NULL,
//     adresse VARCHAR(255),
//     email VARCHAR(150)
// );
class FournisseurRepository{
    private PDO $connexion;

    public function __construct(){
        $db = Database::getInstance();
        $this->connexion = $db->getConnexion();
    }
    private function creeFournisseurDepuisDonnes(array $donnees): Fournisseur{
        return new Fournisseur(
            $donnees['nom'],
            $donnees['telephone'],
            $donnees['adresse'],
            $donnees['email'],
            $donnees['id']
        );
    }

    public function recupererTousLesFournisseurs(): array{
        $statement = $this->connexion->prepare("SELECT * FROM fournisseur ORDER BY nom ASC");
        $statement->execute();
        $fournisseurs = [];
        foreach ($statement->fetchAll() as $donnees) {
         $fournisseurs[] = $this->creeFournisseurDepuisDonnes($donnees);
        }
        return $fournisseurs;
    }
}