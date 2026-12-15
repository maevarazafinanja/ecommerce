CREATE TABLE IF NOT EXISTS categorie (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL
);

INSERT INTO categorie (nom)
VALUES ('Men''s'), ('Women''s'), ('Kid''s');

CREATE TABLE IF NOT EXISTS produit (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    prix REAL NOT NULL,
    description TEXT,
    note REAL,
    photo TEXT,
    categorie_id INTEGER NOT NULL,
    FOREIGN KEY (categorie_id) REFERENCES categorie(id)
);

INSERT INTO produit (nom, prix, description, note, photo, categorie_id)
VALUES
('Classic Spring', 120.00, 'Classic spring shoes.', 5, 'product-01.jpg', 1),
('Air Force 1', 150.00, 'Comfortable sneakers.', 4, 'product-02.jpg', 1),
('Love Nana', 180.00, 'Elegant shoes.', 5, 'product-03.jpg', 1),

('New Green Jacket', 75.00, 'Green jacket.', 4, 'product-04.jpg', 2),
('Classic Dress', 95.00, 'Elegant dress.', 5, 'product-05.jpg', 2),
('Spring Collection', 110.00, 'Spring collection.', 4, 'product-06.jpg', 2),

('School Collection', 60.00, 'Comfortable school shoes.', 4, 'product-07.jpg', 3),
('Summer Cap', 25.00, 'Summer cap.', 5, 'product-08.jpg', 3),
('Kids Shoes', 45.00, 'Shoes for kids.', 4, 'product-09.jpg', 3);