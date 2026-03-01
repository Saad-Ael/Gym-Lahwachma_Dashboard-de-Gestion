-- Données d'exemple supplémentaires pour Gym Lahwachma
-- À exécuter après l'installation pour avoir plus de données de test

USE gym_lahwachma;

-- Ajouter plus de membres avec des dates variées
INSERT INTO members (prenom, nom, cin, montant, contact, date_debut, date_fin) VALUES
('Youssef', 'Benjelloun', 'KL789012', 320.00, '0612345678', '2024-01-01', '2024-12-01'),
('Aicha', 'Chraibi', 'MN345678', 350.00, '0623456789', '2024-02-15', '2024-12-15'),
('Hassan', 'Dahmani', 'OP901234', 280.00, '0634567890', '2024-03-01', '2024-12-01'),
('Fatima', 'El Fassi', 'QR567890', 400.00, '0645678901', '2024-04-10', '2024-12-10'),
('Omar', 'Fassi', 'ST123456', 300.00, '0656789012', '2024-05-05', '2024-12-05'),
('Khadija', 'Ghanmi', 'UV789012', 380.00, '0667890123', '2024-06-20', '2024-12-20'),
('Rachid', 'Hassani', 'WX345678', 350.00, '0678901234', '2024-07-01', '2024-12-01'),
('Naima', 'Idrissi', 'YZ901234', 320.00, '0689012345', '2024-08-15', '2024-12-15'),
('Sara', 'Jabri', 'AB567890', 420.00, '0690123456', '2024-09-01', '2024-12-01'),
('Ahmed', 'Kabbaj', 'CD123456', 300.00, '0601234567', '2024-10-10', '2024-12-10');

-- Ajouter des membres avec des abonnements expirant bientôt
INSERT INTO members (prenom, nom, cin, montant, contact, date_debut, date_fin) VALUES
('Laila', 'Lahlou', 'EF789012', 350.00, '0612345678', '2024-11-01', CURDATE()),
('Mohamed', 'Mansouri', 'GH345678', 320.00, '0623456789', '2024-11-05', DATE_ADD(CURDATE(), INTERVAL 2 DAY)),
('Amina', 'Naciri', 'IJ901234', 380.00, '0634567890', '2024-11-10', DATE_ADD(CURDATE(), INTERVAL 5 DAY)),
('Karim', 'Ouali', 'KL567890', 300.00, '0645678901', '2024-11-15', DATE_ADD(CURDATE(), INTERVAL 7 DAY));

-- Ajouter des membres avec des abonnements en retard
INSERT INTO members (prenom, nom, cin, montant, contact, date_debut, date_fin) VALUES
('Zineb', 'Poujol', 'MN123456', 350.00, '0656789012', '2024-10-01', DATE_SUB(CURDATE(), INTERVAL 3 DAY)),
('Youssef', 'Qadiri', 'OP789012', 320.00, '0667890123', '2024-10-05', DATE_SUB(CURDATE(), INTERVAL 1 DAY)),
('Houda', 'Rahmani', 'QR345678', 400.00, '0678901234', '2024-10-10', DATE_SUB(CURDATE(), INTERVAL 5 DAY));

-- Ajouter des paiements historiques
INSERT INTO payments (member_id, montant, date_paiement) VALUES
-- Paiements pour les membres existants
(1, 300.00, '2024-01-15 10:30:00'),
(1, 300.00, '2024-02-15 14:20:00'),
(1, 300.00, '2024-03-15 09:15:00'),
(2, 350.00, '2024-02-01 16:45:00'),
(2, 350.00, '2024-03-01 11:30:00'),
(2, 350.00, '2024-04-01 13:20:00'),
(3, 280.00, '2024-03-10 15:10:00'),
(3, 280.00, '2024-04-10 12:45:00'),
(3, 280.00, '2024-05-10 10:15:00'),
(4, 400.00, '2024-04-05 14:30:00'),
(4, 400.00, '2024-05-05 16:20:00'),
(4, 400.00, '2024-06-05 11:45:00'),
(5, 320.00, '2024-05-20 13:15:00'),
(5, 320.00, '2024-06-20 15:30:00'),
(5, 320.00, '2024-07-20 09:45:00'),
(6, 300.00, '2024-06-15 12:20:00'),
(6, 300.00, '2024-07-15 14:10:00'),
(6, 300.00, '2024-08-15 16:30:00'),
(7, 380.00, '2024-07-01 10:45:00'),
(7, 380.00, '2024-08-01 13:20:00'),
(7, 380.00, '2024-09-01 15:15:00'),
(8, 350.00, '2024-08-10 11:30:00'),
(8, 350.00, '2024-09-10 14:45:00'),
(8, 350.00, '2024-10-10 16:20:00'),
(9, 300.00, '2024-09-05 12:15:00'),
(9, 300.00, '2024-10-05 15:30:00'),
(9, 300.00, '2024-11-05 17:45:00'),
(10, 420.00, '2024-10-20 14:20:00'),
(10, 420.00, '2024-11-20 16:30:00');

-- Ajouter des notes supplémentaires
INSERT INTO notes (member_id, texte) VALUES
(1, 'Membre très assidu, toujours présent le matin à 6h'),
(1, 'Préfère les cours de musculation, évite le cardio'),
(2, 'Blessure au dos, éviter les exercices de soulevé de terre'),
(2, 'Très motivée pour perdre du poids, excellente progression'),
(3, 'Nouveau membre, orientation nécessaire sur les équipements'),
(3, 'Très timide, préfère les horaires moins fréquentés'),
(4, 'Membre VIP, accès prioritaire aux équipements premium'),
(4, 'Coach personnel, tarif préférentiel négocié'),
(5, 'Paiement toujours en retard, à surveiller de près'),
(5, 'Très motivé mais manque de régularité'),
(6, 'Excellente progression, candidate pour devenir coach'),
(6, 'Très sociable, aide souvent les nouveaux membres'),
(7, 'Membre depuis 2 ans, très fidèle et régulier'),
(7, 'Préfère les cours collectifs, très participatif'),
(8, 'Problème de genou, éviter les squats profonds'),
(8, 'Très disciplinée, suit parfaitement les programmes'),
(9, 'Membre senior, adapte les exercices selon ses capacités'),
(9, 'Très respectueux des règles de la salle'),
(10, 'Coach expérimenté, donne des conseils aux autres membres'),
(10, 'Très professionnel, excellent ambassadeur de la salle');

-- Ajouter des paiements récents pour les nouveaux membres
INSERT INTO payments (member_id, montant, date_paiement) VALUES
(11, 350.00, '2024-11-01 10:00:00'),
(12, 320.00, '2024-11-05 14:30:00'),
(13, 380.00, '2024-11-10 16:15:00'),
(14, 300.00, '2024-11-15 12:45:00');

-- Mettre à jour quelques dates pour avoir des scénarios variés
UPDATE members SET date_fin = DATE_ADD(CURDATE(), INTERVAL 1 DAY) WHERE id = 15;
UPDATE members SET date_fin = DATE_ADD(CURDATE(), INTERVAL 3 DAY) WHERE id = 16;
UPDATE members SET date_fin = DATE_ADD(CURDATE(), INTERVAL 6 DAY) WHERE id = 17;
