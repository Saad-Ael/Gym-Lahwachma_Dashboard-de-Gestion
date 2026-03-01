-- Base de données pour Gym Lahwachma
-- Création de la base de données
CREATE DATABASE IF NOT EXISTS gym_lahwachma CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE gym_lahwachma;

-- Table des membres
CREATE TABLE members (
    id INT AUTO_INCREMENT PRIMARY KEY,
    prenom VARCHAR(50) NOT NULL,
    nom VARCHAR(50) NOT NULL,
    cin VARCHAR(10) NOT NULL UNIQUE,
    montant DECIMAL(10,2) NOT NULL,
    contact VARCHAR(20),
    date_debut DATE NOT NULL,
    date_fin DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Table des paiements
CREATE TABLE payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    member_id INT NOT NULL,
    montant DECIMAL(10,2) NOT NULL,
    date_paiement TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (member_id) REFERENCES members(id) ON DELETE CASCADE
);

-- Table des notes
CREATE TABLE notes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    member_id INT NOT NULL,
    texte TEXT NOT NULL,
    date_note TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (member_id) REFERENCES members(id) ON DELETE CASCADE
);

-- Index pour optimiser les recherches
CREATE INDEX idx_members_cin ON members(cin);
CREATE INDEX idx_members_date_fin ON members(date_fin);
CREATE INDEX idx_payments_member_id ON payments(member_id);
CREATE INDEX idx_payments_date ON payments(date_paiement);
CREATE INDEX idx_notes_member_id ON notes(member_id);

-- Données de test
INSERT INTO members (prenom, nom, cin, montant, contact, date_debut, date_fin) VALUES
('Ahmed', 'Alami', 'AB123456', 300.00, '0612345678', '2024-01-15', '2024-12-15'),
('Fatima', 'Benali', 'CD789012', 350.00, '0623456789', '2024-02-01', '2024-12-01'),
('Omar', 'Chraibi', 'EF345678', 280.00, '0634567890', '2024-03-10', '2024-12-10'),
('Aicha', 'Dahmani', 'GH901234', 400.00, '0645678901', '2024-04-05', '2024-12-05'),
('Youssef', 'El Fassi', 'IJ567890', 320.00, '0656789012', '2024-05-20', '2024-12-20'),
('Khadija', 'Fassi', 'KL123456', 300.00, '0667890123', '2024-06-15', '2024-12-15'),
('Hassan', 'Ghanmi', 'MN789012', 380.00, '0678901234', '2024-07-01', '2024-12-01'),
('Naima', 'Hassani', 'OP345678', 350.00, '0689012345', '2024-08-10', '2024-12-10'),
('Rachid', 'Idrissi', 'QR901234', 300.00, '0690123456', '2024-09-05', '2024-12-05'),
('Sara', 'Jabri', 'ST567890', 420.00, '0601234567', '2024-10-20', '2024-12-20');

-- Paiements de test
INSERT INTO payments (member_id, montant, date_paiement) VALUES
(1, 300.00, '2024-01-15 10:30:00'),
(2, 350.00, '2024-02-01 14:20:00'),
(3, 280.00, '2024-03-10 09:15:00'),
(4, 400.00, '2024-04-05 16:45:00'),
(5, 320.00, '2024-05-20 11:30:00'),
(6, 300.00, '2024-06-15 13:20:00'),
(7, 380.00, '2024-07-01 15:10:00'),
(8, 350.00, '2024-08-10 12:45:00'),
(9, 300.00, '2024-09-05 10:15:00'),
(10, 420.00, '2024-10-20 14:30:00');

-- Notes de test
INSERT INTO notes (member_id, texte) VALUES
(1, 'Membre très assidu, toujours présent le matin'),
(2, 'Préfère les cours de yoga, à noter pour les recommandations'),
(3, 'Blessure au genou, éviter les exercices d\'impact'),
(4, 'Membre VIP, accès prioritaire aux équipements'),
(5, 'Nouveau membre, orientation nécessaire'),
(6, 'Paiement toujours en retard, à surveiller'),
(7, 'Très motivé, progression rapide'),
(8, 'Préfère les horaires du soir'),
(9, 'Membre depuis 2 ans, très fidèle'),
(10, 'Coach personnel, tarif préférentiel');
