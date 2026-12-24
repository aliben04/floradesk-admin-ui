
CREATE TABLE IF NOT EXISTS categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name_ VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE IF NOT EXISTS plante (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(255) NOT NULL UNIQUE,
    prix_vente DECIMAL(10,2) NOT NULL CHECK (prix_vente > 0),
    stock INT DEFAULT 10 CHECK (stock >= 0),
    seuil INT DEFAULT 10,
    category_id INT NOT NULL,
    image_ VARCHAR(500),

    CONSTRAINT fk_plante_category
        FOREIGN KEY (category_id)
        REFERENCES categories(id)
        ON DELETE RESTRICT
);

CREATE TABLE IF NOT EXISTS fournisseur (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(255) NOT NULL,
    ville VARCHAR(255) DEFAULT 'Safi'
);

CREATE TABLE IF NOT EXISTS plante_fournisseur (
    prix_achat DECIMAL(10,2) NOT NULL CHECK (prix_achat > 0),
    fournisseur_id INT NOT NULL,
    plante_id INT NOT NULL,

    PRIMARY KEY (fournisseur_id, plante_id),

    FOREIGN KEY (fournisseur_id)
        REFERENCES fournisseur(id) ON DELETE CASCADE,

    FOREIGN KEY (plante_id)
        REFERENCES plante(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS client (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(255) NOT NULL,
    ville VARCHAR(255) DEFAULT 'Safi',
    email VARCHAR(255) NOT NULL UNIQUE
);

CREATE TABLE IF NOT EXISTS commande (
    id_commande INT PRIMARY KEY AUTO_INCREMENT,
    date_commande DATE NOT NULL,
    statut VARCHAR(255) NOT NULL,
    client_id INT NOT NULL,

    FOREIGN KEY (client_id)
        REFERENCES client(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS ligne_commande (
    id_plante INT NOT NULL,
    id_commande INT NOT NULL,
    quantite INT NOT NULL CHECK (quantite > 0),
    prix_unitaire DECIMAL(10,2) NOT NULL CHECK (prix_unitaire > 0),

    PRIMARY KEY (id_plante, id_commande),

    FOREIGN KEY (id_plante)
        REFERENCES plante(id) ON DELETE CASCADE,

    FOREIGN KEY (id_commande)
        REFERENCES commande(id_commande) ON DELETE CASCADE
);
