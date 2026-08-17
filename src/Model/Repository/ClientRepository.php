<?php
require_once __DIR__ .'/../../Core/Database.php';
require_once __DIR__ .'/../Entity/Client.php';
// CREATE TABLE client (
//     id SERIAL PRIMARY KEY,
//     nom VARCHAR(100) NOT NULL,
//     prenom  VARCHAR(100) NOT NULL,
//     telephone VARCHAR(20)  NOT NULL,
//     email VARCHAR(50),
//     limite_credit  NUMERIC(10,2) NOT NULL DEFAULT 0,
//     CONSTRAINT check_client_limite CHECK (limite_credit >= 0)
// );
class ClientRepository{
    private PDO $connexion;
    public function __construct(){
        $db = Database::getInstance();
        $this->connexion = $db->getConnexion();
    }
    private function creeClientDepuisDonnes(array $donnees):Client{
        return new Client(
            $donnees['nom'],
            $donnees['prenom'],
            $donnees['telephone'],
            $donnees['limite_credit'],
            $donnees['email'],
            $donnees['id']
        );
    }
    public function recupererTousLesClients(): array{
        $statement = $this->connexion->prepare("SELECT * FROM client ORDER BY nom ASC");
        $statement->execute();
        $clients = [];
        foreach ($statement->fetchAll() as $donnees) {
        $clients[] = $this->creeClientDepuisDonnes($donnees);
        }
        return $clients;
    }
}