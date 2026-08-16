<?php

class Produit{
    private ?int $id;
    private string $nom;
    private float $prixUnitaire;
    private int $quantiteStock;

    public function __construct(string $nom, float $prixUnitaire, int $quantiteStock, ?int $id = null)
    {
        $this->id = $id;
        $this->nom = $nom;
        $this->prixUnitaire = $prixUnitaire;
        $this->quantiteStock = $quantiteStock;
    }

    public function getId(): ?int{
        return $this->id;
    }

    public function getNom(): string{
        return $this->nom;
    }
        public function getPrixUnitaire(): float {
        return $this->prixUnitaire;
    }

    public function getQuantiteStock(): int{
        return $this->quantiteStock;
    }
public function produitEnRupture(): bool{
        return $this->quantiteStock <= 0;
    }

    public function decrementerStock(int $quantite): void{
        if ($quantite > $this->quantiteStock) {
            throw new Exception("le stock insuffisant pour ce produit");
        }
        $this->quantiteStock = $this->quantiteStock - $quantite;
    }

    public function incrementerStock(int $quantite): void{
        $this->quantiteStock = $this->quantiteStock + $quantite;
    }
}