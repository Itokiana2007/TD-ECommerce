CREATE TABLE IF NOT EXISTS produit_photos (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    produit_id INTEGER NOT NULL,
    chemin VARCHAR(255) NOT NULL,
    FOREIGN KEY (produit_id) REFERENCES produits(id) ON DELETE CASCADE
);


CREATE TABLE categorie (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT
);
INSERT INTO categorie (nom) VALUES ('Men''s'), ('Women''s'), ('Kid''s');

-- produit 
CREATE TABLE produit  (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    prix REAL NOT NULL,
    description TEXT,
    note INTEGER CHECK(note BETWEEN 1 AND 5),
    photo TEXT,
    categorie_id INTEGER NOT NULL,

    FOREIGN KEY (categorie_id)
        REFERENCES categorie(id)
);

INSERT INTO produit
(nom, prix, description, note, photo, categorie_id)
VALUES
(
    'Classic Spring',
    120.00,
    'Classic spring outfit for men. Comfortable and elegant.',
    5,
    'men-01.jpg',
    1
),
(
    'Air Force 1 X',
    90.00,
    'Modern sneakers with a clean and comfortable design.',
    4,
    'men-02.jpg',
    1
),
(
    'Love Nana 20',
    150.00,
    'Casual clothing with a modern and stylish appearance.',
    5,
    'men-03.jpg',
    1
);

INSERT INTO produit
(nom, prix, description, note, photo, categorie_id)
VALUES
(
    'New Green Jacket',
    75.00,
    'Elegant green jacket for women, perfect for everyday wear.',
    5,
    'women-01.jpg',
    2
),
(
    'Classic Dress',
    110.00,
    'Beautiful classic dress suitable for different occasions.',
    4,
    'women-02.jpg',
    2
),
(
    'Spring Collection',
    95.00,
    'Modern spring collection with a comfortable and elegant style.',
    5,
    'women-03.jpg',
    2
);

INSERT INTO produit
(nom, prix, description, note, photo, categorie_id)
VALUES
(
    'School Collection',
    45.00,
    'Comfortable outfit designed for children at school.',
    4,
    'kid-01.jpg',
    3
),
(
    'Summer Cap',
    25.00,
    'Lightweight summer cap for children.',
    5,
    'kid-02.jpg',
    3
),
(
    'Classic Kid Shoes',
    55.00,
    'Comfortable shoes designed for everyday activities.',
    4,
    'kid-03.jpg',
    3
);