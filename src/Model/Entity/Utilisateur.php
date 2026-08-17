<?php
// CREATE TABLE utilisateur (
//     id             SERIAL PRIMARY KEY,
//     nom            VARCHAR(100) NOT NULL,
//     email          VARCHAR(150) NOT NULL UNIQUE,
//     mot_de_passe   VARCHAR(255) NOT NULL,
//     role           VARCHAR(20)  NOT NULL,
//     CONSTRAINT check_utilisateur_role CHECK (role IN ('ADMIN', 'CHARGEDEVENTE', 'CHARGERDESTOCK', 'INVENTAIRE'))
// );
class Utilisateur{
    private ?int $id;
    private string $nom;
    private string $email;
    private string $motDePasse;
    private string $role;

    public function __construct(string $nom, string $email, string $motDePasse, string $role, ?int $id = null){
        $this->id = $id;
        $this->nom = $nom;
        $this->email = $email;
        $this->motDePasse = $motDePasse;
        $this->role = $role;
    }

    public function getId(): ?int {
        return $this->id;
    }

    public function getNom(): string {
        return $this->nom;
    }

    public function getEmail(): string{
        return $this->email;
    }

    public function getMotDePasse():string{
        return $this->motDePasse;
    }

    public function getRole():string{
        return $this->role;
    }

    public function aLeRole(string $roleAVerifier): bool  {
        return $this->role === $roleAVerifier;
    }
}