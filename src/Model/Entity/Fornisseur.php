<?php
// CREATE TABLE fournisseur (
//     id  SERIAL PRIMARY KEY,
//     nom VARCHAR(150) NOT NULL,
//     telephone VARCHAR(20)  NOT NULL,
//     adresse VARCHAR(255),
//     email VARCHAR(150)
// );
class Fournisseur
{
    private ?int $id;
    private string $nom;
    private string $telephone;
    private ?string $adresse;
    private ?string $email;

    public function __construct(string $nom, string $telephone, ?string $adresse = null, ?string $email = null, ?int $id = null)
    {
        $this->id = $id;
        $this->nom = $nom;
        $this->telephone = $telephone;
        $this->adresse = $adresse;
        $this->email = $email;
    }

    public function getId(): ?int {
        return $this->id;
    }

    public function getNom(): string {
        return $this->nom;
    }

    public function getTelephone(): string{
        return $this->telephone;
    }

public function getAdresse(): ?string{
        return $this->adresse;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }
}