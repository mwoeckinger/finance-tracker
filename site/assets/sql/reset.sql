USE db;
-- DROP bestehende Tabellen
DROP TABLE IF EXISTS booking_categories;
DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS bookings;
DROP TABLE IF EXISTS categories;

-- CREATE users
CREATE TABLE users (
                       id INT AUTO_INCREMENT PRIMARY KEY,
                       userName VARCHAR(50) NOT NULL UNIQUE,
                       passwordHash VARCHAR(255) NOT NULL,
                       firstName VARCHAR(50),
                       lastName VARCHAR(50),
                       role ENUM('user', 'admin') DEFAULT 'user',
                       image VARCHAR(255),
                       isEnabled BOOLEAN DEFAULT TRUE
);

-- CREATE categories
CREATE TABLE categories (
                            id INT AUTO_INCREMENT PRIMARY KEY,
                            name VARCHAR(50) NOT NULL
);

-- CREATE bookings
CREATE TABLE bookings (
                          id INT AUTO_INCREMENT PRIMARY KEY,
                          userId INT NOT NULL,
                          description VARCHAR(255),
                          amount DECIMAL(10,2),
                          bookingDate DATETIME NOT NULL,
                          deleted BOOLEAN DEFAULT FALSE,
                          FOREIGN KEY (userId) REFERENCES users(id) ON DELETE CASCADE
);

-- CREATE booking_categories
CREATE TABLE booking_categories (
                                    bookingId INT,
                                    categoryId INT,
                                    PRIMARY KEY (bookingId, categoryId),
                                    FOREIGN KEY (bookingId) REFERENCES bookings(id) ON DELETE CASCADE,
                                    FOREIGN KEY (categoryId) REFERENCES categories(id)
);

CREATE TABLE user_logs (
                           id INT AUTO_INCREMENT PRIMARY KEY,
                           timestamp DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                           ip VARCHAR(45),
                           user_id INT REFERENCES users(id) ON DELETE CASCADE,
                           request_method VARCHAR(10),
                           action VARCHAR(255),
                           meta VARCHAR(255)
);

-- INSERT users
INSERT INTO users (userName, passwordHash, firstName, lastName, role, image) VALUES
 ('admin', '$2y$10$5zubOwfH1UyONtK6SFLVN.gcsb5E5Ysq8KFDZZOjwB9Wjb1F1FQTi', 'Admin', 'User', 'admin', 'admin.jpg'),
 ('mike', '$2y$10$E0Uy8abgmgB7kM06gjKEH.59UYxvjH8ai1M2UaP0TPhldwn6yB2Xi', 'Michael', 'Wöckinger', 'user', 'mike.jpg');

-- INSERT categories
INSERT INTO categories (name) VALUES
('Lebensmittel'),
('Miete'),
('Freizeit'),
('Transport'),
('Gesundheit'),
('Haustiere'),
('Einnahmen'),
('Sonstiges');

-- INSERT bookings for admin (userId = 1)
INSERT INTO bookings (userId, description, amount, bookingDate) VALUES
(1, 'Wocheneinkauf bei Hofer', -76.90, '2025-06-01'),
(1, 'Monatsmiete', -890.00, '2025-06-01'),
(1, 'ÖBB Monatskarte', -55.00, '2025-06-02'),
(1, 'Arztbesuch Hautarzt', -35.00, '2025-06-02'),
(1, 'Kaffee mit Freunden', -9.80, '2025-06-03'),
(1, 'Netflix Abo', -13.99, '2025-06-04'),
(1, 'Tankstelle Shell', -68.30, '2025-06-05'),
(1, 'Apotheke Medikamente', -22.50, '2025-06-06'),
(1, 'Fitnessstudio Monatsbeitrag', -29.90, '2025-06-06'),
(1, 'Hundefutter ZooPlus', -49.90, '2025-06-07');


-- INSERT bookings for mike (userId = 2)
INSERT INTO bookings (userId, description, amount, bookingDate) VALUES
(2, 'Mittagessen Mensa', -4.80, '2025-06-01'),
(2, 'Bücher für Studium', -38.00, '2025-06-01'),
(2, 'Wochenendausflug Zugticket', -23.60, '2025-06-02'),
(2, 'Tanken Jet', -71.45, '2025-06-03'),
(2, 'Arztbesuch Zahnarzt', -67.00, '2025-06-04'),
(2, 'Pizza mit Freunden', -18.30, '2025-06-04'),
(2, 'Steam Game Sale', -12.99, '2025-06-05'),
(2, 'Spotify Abo', -9.99, '2025-06-05'),
(2, 'Katzenstreu & Futter', -34.20, '2025-06-06'),
(2, 'Handyrechnung A1', -21.40, '2025-06-07'),
-- Einnahmen
(2, 'Monatslohn Juni', 1600.00, '2025-06-01'),
(2, 'ebay Verkauf Monitor', 85.00, '2025-06-03'),
(2, 'Nebenjob Nachhilfe', 120.00, '2025-06-06'),
(2, 'Geldgeschenk Oma', 50.00, '2025-06-08'),
-- Zusätzliche Ausgaben
(2, 'Netflix Abo', -12.99, '2025-06-08'),
(2, 'Supermarkt Hofer', -32.70, '2025-06-09'),
(2, 'Friseur', -20.00, '2025-06-09'),
(2, 'Kinoabend mit Alex', -11.50, '2025-06-10'),
(2, 'Drogerie DM', -14.95, '2025-06-11'),
(2, 'Benzin Shell', -60.30, '2025-06-12'),
(2, 'Stromrechnung', -45.00, '2025-06-13'),
(2, 'Mittagessen Uni', -5.20, '2025-06-13'),
(2, 'ebay Kauf Kopfhörer', -29.90, '2025-06-14'),
(2, 'Gehhilfe Tierarzt Katze', -90.00, '2025-06-15'),
(2, 'Studentenparty Beitrag', -10.00, '2025-06-16'),
(2, 'Fahrrad Ersatzteile', -36.40, '2025-06-17');
-- INSERT booking_categories
-- JANUAR
INSERT INTO bookings (userId, description, amount, bookingDate) VALUES
                                                                    (2, 'Monatslohn Januar', 1600.00, '2025-01-01'),
                                                                    (2, 'Supermarkt Einkauf', -45.20, '2025-01-03'),
                                                                    (2, 'Jahreskarte ÖBB', -780.00, '2025-01-04'),
                                                                    (2, 'Netflix', -12.99, '2025-01-06'),
                                                                    (2, 'Miete Jänner', -450.00, '2025-01-05');

-- Zuordnung
INSERT INTO booking_categories (bookingId, categoryId) VALUES
                                                           (LAST_INSERT_ID()-4, 7),
                                                           (LAST_INSERT_ID()-3, 1),
                                                           (LAST_INSERT_ID()-2, 4),
                                                           (LAST_INSERT_ID()-1, 3),
                                                           (LAST_INSERT_ID(), 2);

-- FEBRUAR
INSERT INTO bookings (userId, description, amount, bookingDate) VALUES
                                                                    (2, 'Monatslohn Februar', 1600.00, '2025-02-01'),
                                                                    (2, 'Haarschnitt', -25.00, '2025-02-02'),
                                                                    (2, 'Pizza mit Freunden', -18.90, '2025-02-04'),
                                                                    (2, 'Miete Februar', -450.00, '2025-02-05'),
                                                                    (2, 'Verkauf alte Bücher', 42.50, '2025-02-07');

-- Zuordnung
INSERT INTO booking_categories (bookingId, categoryId) VALUES
                                                           (LAST_INSERT_ID()-4, 7),
                                                           (LAST_INSERT_ID()-3, 5),
                                                           (LAST_INSERT_ID()-2, 3),
                                                           (LAST_INSERT_ID()-1, 2),
                                                           (LAST_INSERT_ID(), 7);

-- MÄRZ
INSERT INTO bookings (userId, description, amount, bookingDate) VALUES
                                                                    (2, 'Monatslohn März', 1600.00, '2025-03-01'),
                                                                    (2, 'Tankstelle Jet', -65.00, '2025-03-02'),
                                                                    (2, 'Spotify', -9.99, '2025-03-05'),
                                                                    (2, 'Miete März', -450.00, '2025-03-05'),
                                                                    (2, 'Kino', -12.00, '2025-03-06');

-- Zuordnung
INSERT INTO booking_categories (bookingId, categoryId) VALUES
                                                           (LAST_INSERT_ID()-4, 7),
                                                           (LAST_INSERT_ID()-3, 4),
                                                           (LAST_INSERT_ID()-2, 3),
                                                           (LAST_INSERT_ID()-1, 2),
                                                           (LAST_INSERT_ID(), 3);

-- APRIL
INSERT INTO bookings (userId, description, amount, bookingDate) VALUES
                                                                    (2, 'Monatslohn April', 1600.00, '2025-04-01'),
                                                                    (2, 'Supermarkt Billa', -38.70, '2025-04-02'),
                                                                    (2, 'A1 Rechnung', -23.45, '2025-04-03'),
                                                                    (2, 'Miete April', -450.00, '2025-04-05'),
                                                                    (2, 'Verkauf Fahrrad', 120.00, '2025-04-06');

-- Zuordnung
INSERT INTO booking_categories (bookingId, categoryId) VALUES
                                                           (LAST_INSERT_ID()-4, 7),
                                                           (LAST_INSERT_ID()-3, 1),
                                                           (LAST_INSERT_ID()-2, 1),
                                                           (LAST_INSERT_ID()-1, 2),
                                                           (LAST_INSERT_ID(), 7);

-- MAI
INSERT INTO bookings (userId, description, amount, bookingDate) VALUES
                                                                    (2, 'Monatslohn Mai', 1600.00, '2025-05-01'),
                                                                    (2, 'Drogerie', -17.80, '2025-05-02'),
                                                                    (2, 'Uni Druckkosten', -5.00, '2025-05-04'),
                                                                    (2, 'Miete Mai', -450.00, '2025-05-05'),
                                                                    (2, 'Nachhilfe Schüler', 80.00, '2025-05-07');

-- Zuordnung
INSERT INTO booking_categories (bookingId, categoryId) VALUES
                                                           (LAST_INSERT_ID()-4, 7),
                                                           (LAST_INSERT_ID()-3, 1),
                                                           (LAST_INSERT_ID()-2, 1),
                                                           (LAST_INSERT_ID()-1, 2),
                                                           (LAST_INSERT_ID(), 7);




















-- admin bookings: IDs 1–10
INSERT INTO booking_categories (bookingId, categoryId) VALUES
(1, 1),
(2, 2),
(3, 4),
(4, 5),
(5, 3),
(6, 3),
(7, 4),
(8, 5),
(9, 3),
(10, 6),
-- Einnahmen (Kategorie 7)
(21, 7),
(22, 7),
(23, 7),
(24, 7),

-- Ausgaben
(25, 3),  -- Netflix → Freizeit
(26, 1),  -- Hofer → Lebensmittel
(27, 5),  -- Friseur → Gesundheit
(28, 3),  -- Kino → Freizeit
(29, 1),  -- Drogerie → Lebensmittel
(30, 4),  -- Benzin → Transport
(31, 2),  -- Strom → Miete
(32, 1),  -- Mensa → Lebensmittel
(33, 3),  -- Kopfhörer → Freizeit
(34, 6),  -- Tierarzt → Haustiere
(35, 3),  -- Party → Freizeit
(36, 4);  -- Fahrradteile → Transport
-- mike bookings: IDs 11–20
INSERT INTO booking_categories (bookingId, categoryId) VALUES
(11, 1),
(12, 3),
(13, 4),
(14, 4),
(15, 5),
(16, 3),
(17, 3),
(18, 3),
(19, 6),
(20, 3);
