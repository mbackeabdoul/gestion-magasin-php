<?php
class Database{
        private static ?Database $instance = null;
        private PDO $connexion;
        private string $baseDeDonner;
        private function __construct()
        {
            try{
            $this->connexion = new PDO(
            "pgsql:host=localhost;port=5432;dbname=gestion_magasin_db",
            "gerant_magasin_user",
            "passer123",

            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
            );
             $this->baseDeDonner = "postgresql";
            } 
            catch (PDOException $e) {
                $cheminSqlLite = __DIR__ . "/../../baseDeDonnes/erp.db";
                $this->connexion = new PDO(
                  "sqlite:". $cheminSqlLite,null,
                null,
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
             );
                $this->connexion->exec("PRAGMA foreign_keys = ON");
                $this->baseDeDonner = "sqlite";
                }
                var_dump($this->baseDeDonner);
        }

        public static function getInstance():Database
        {
        if (Database::$instance === null) {
        Database::$instance = new Database();
        }
    return Database::$instance;
 }

    public function getConnexion(): PDO
    {
    return $this->connexion;
    }

}