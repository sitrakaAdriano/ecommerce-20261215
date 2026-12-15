DROP TABLE IF EXISTS produit;
DROP TABLE IF EXISTS categorie;

CREATE TABLE categorie (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL
);

INSERT INTO categorie (nom) VALUES ('Men''s'), ('Women''s'), ('Kid''s');

CREATE TABLE produit (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    prix REAL NOT NULL,
    description TEXT,
    note INTEGER NOT NULL DEFAULT 5,
    photo TEXT,
    categorie_id INTEGER NOT NULL,
    FOREIGN KEY (categorie_id) REFERENCES categorie(id)
);

INSERT INTO produit (nom, prix, description, note, photo, categorie_id) VALUES
    ('Classic Spring', 120.00, 'Collection classique pour homme.', 5, 'men-01.jpg', 1),
    ('Air Force X', 90.00, 'Style urbain et confortable pour homme.', 4, 'men-02.jpg', 1),
    ('Men Jacket', 150.00, 'Veste elegante pour homme.', 5, 'men-03.jpg', 1),
    ('New Green Jacket', 75.00, 'Veste legere pour femme.', 5, 'women-01.jpg', 2),
    ('Classic Dress', 45.00, 'Robe classique pour femme.', 4, 'women-02.jpg', 2),
    ('Spring Collection', 130.00, 'Tenue tendance de printemps pour femme.', 5, 'women-03.jpg', 2),
    ('School Collection', 80.00, 'Collection pratique pour enfant.', 5, 'kid-01.jpg', 3),
    ('Summer Cap', 12.00, 'Casquette legere pour enfant.', 4, 'kid-02.jpg', 3),
    ('Classic Kid', 30.00, 'Tenue classique pour enfant.', 5, 'kid-03.jpg', 3);
