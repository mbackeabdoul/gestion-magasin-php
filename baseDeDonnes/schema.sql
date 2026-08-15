
CREATE TABLE utilisateur (
    id             SERIAL PRIMARY KEY,
    nom            VARCHAR(100) NOT NULL,
    email          VARCHAR(150) NOT NULL UNIQUE,
    mot_de_passe   VARCHAR(255) NOT NULL,
    role           VARCHAR(20)  NOT NULL,
    CONSTRAINT check_utilisateur_role CHECK (role IN ('ADMIN', 'CHARGEDEVENTE', 'CHARGERDESTOCK', 'INVENTAIRE'))
);

CREATE TABLE client (
    id SERIAL PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom  VARCHAR(100) NOT NULL,
    telephone VARCHAR(20)  NOT NULL,
    email VARCHAR(50),
    limite_credit  NUMERIC(10,2) NOT NULL DEFAULT 0,
    CONSTRAINT check_client_limite CHECK (limite_credit >= 0)
);

CREATE TABLE fournisseur (
    id  SERIAL PRIMARY KEY,
    nom VARCHAR(150) NOT NULL,
    telephone VARCHAR(20)  NOT NULL,
    adresse VARCHAR(255),
    email VARCHAR(150)
);

CREATE TABLE produit (
    id  SERIAL PRIMARY KEY,
    nom  VARCHAR(150) NOT NULL,
    prix_unitaire NUMERIC(12,2) NOT NULL,
    quantite_stock INTEGER NOT NULL DEFAULT 0,
    CONSTRAINT check_produit_prix  CHECK (prix_unitaire >= 0),
    CONSTRAINT check_produit_stock CHECK (quantite_stock >= 0)
);

CREATE TABLE commande (
    id  SERIAL PRIMARY KEY,
    client_id       INTEGER NOT NULL REFERENCES client(id) ON DELETE RESTRICT,
    date_creation TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    montant_total  NUMERIC(12,2) NOT NULL DEFAULT 0,
    mode_reglement VARCHAR(20) NOT NULL,
    montant_verse NUMERIC(12,2) NOT NULL DEFAULT 0,
    CONSTRAINT check_commande_total CHECK (montant_total >= 0),
    CONSTRAINT check_commande_verse CHECK (montant_verse >= 0),
    CONSTRAINT check_commande_mode CHECK (mode_reglement IN ('Wave', 'Orange Money', 'Liquides'))
);

CREATE TABLE ligne_commande (
    id  SERIAL PRIMARY KEY,
    commande_id INTEGER NOT NULL REFERENCES commande(id) ON DELETE CASCADE,
    produit_id INTEGER NOT NULL REFERENCES produit(id)  ON DELETE RESTRICT,
    quantite INTEGER NOT NULL,
    prix_unitaire  NUMERIC(12,2) NOT NULL,
    CONSTRAINT check_ligne_commande_qte  CHECK (quantite > 0),
    CONSTRAINT check_ligne_commande_prix CHECK (prix_unitaire >= 0)
);

CREATE TABLE dette (
    id  SERIAL PRIMARY KEY,
    client_id INTEGER NOT NULL REFERENCES client(id)   ON DELETE RESTRICT,
    commande_id  INTEGER NOT NULL REFERENCES commande(id) ON DELETE RESTRICT,
    montant_initial  NUMERIC(12,2) NOT NULL,
    montant_paye NUMERIC(12,2) NOT NULL DEFAULT 0,
    date_creation  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    statut VARCHAR(20) NOT NULL DEFAULT 'NON SOLDEE',
    CONSTRAINT uq_dette_commande  UNIQUE (commande_id),
    CONSTRAINT check_dette_initial CHECK (montant_initial >= 0),
    CONSTRAINT check_dette_paye CHECK (montant_paye >= 0),
    CONSTRAINT check_dette_statut CHECK (statut IN ('SOLDEE', 'NON SOLDEE'))
);

CREATE TABLE paiement (
    id SERIAL PRIMARY KEY,
    dette_id INTEGER NOT NULL REFERENCES dette(id) ON DELETE CASCADE,
    montant_verse  NUMERIC(12,2) NOT NULL,
    mode_paiement  VARCHAR(20) NOT NULL,
    date_versement TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT check_paiement_montant CHECK (montant_verse > 0),
    CONSTRAINT check_paiement_mode CHECK (mode_paiement IN ('Wave', 'Orange Money', 'Especes', 'Virement'))
);

CREATE TABLE approvisionnement (
    id SERIAL PRIMARY KEY,
    fournisseur_id INTEGER NOT NULL REFERENCES fournisseur(id) ON DELETE RESTRICT,
    date_reception TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    statut VARCHAR(20) NOT NULL DEFAULT 'EN COURS',
    CONSTRAINT check_appro_statut CHECK (statut IN ('EN COURS', 'REÇU'))
);

CREATE TABLE ligne_approvisionnement (
    id SERIAL PRIMARY KEY,
    approvisionnement_id   INTEGER NOT NULL REFERENCES approvisionnement(id) ON DELETE CASCADE,
    produit_id  INTEGER NOT NULL REFERENCES produit(id) ON DELETE RESTRICT,
    quantite_livree INTEGER NOT NULL,
    cout_achat_unitaire NUMERIC(12,2) NOT NULL,
    CONSTRAINT check_ligne_appro_qte  CHECK (quantite_livree >= 0),
    CONSTRAINT check_ligne_appro_cout CHECK (cout_achat_unitaire >= 0)
);
CREATE INDEX idx_commande_client ON commande(client_id);
CREATE INDEX idx_dette_client ON dette(client_id);
CREATE INDEX idx_ligne_commande_cmd ON ligne_commande(commande_id);
CREATE INDEX idx_appro_fournisseur  ON approvisionnement(fournisseur_id);