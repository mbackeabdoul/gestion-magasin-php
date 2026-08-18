<?php
class Client{
    private ?int $id;
    private string $nom;
    private string $prenom;
    private string $telephone;
    private ?string $email;
    private float $limiteCredit;
    public function __construct(string $nom, string $prenom, string $telephone, float $limiteCredit, ?string $email = null, ?int $id = null){
        $this->id = $id;
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->telephone = $telephone;
        $this->email = $email;
        $this->limiteCredit = $limiteCredit;
    }
    public function getId(): ?int {
        return $this->id;
    }
    public function getNom(): string{
        return $this->nom;
    }
    public function getPrenom(): string
    {
        return $this->prenom;
    }
    public function getTelephone(): string
    {
        return $this->telephone;
    }
    public function getEmail(): ?string {
        return $this->email;
    }
    public function getLimiteCredit(): float{
        return $this->limiteCredit;
    }
}