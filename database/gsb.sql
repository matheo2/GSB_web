CREATE DATABASE IF NOT EXISTS gsb CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE gsb;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS commande_lignes;
DROP TABLE IF EXISTS commandes;
DROP TABLE IF EXISTS produits;
DROP TABLE IF EXISTS frais;
DROP TABLE IF EXISTS comptes_rendus;
DROP TABLE IF EXISTS types_frais;
DROP TABLE IF EXISTS users;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    login VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    role ENUM('visiteur_medical', 'responsable_secteur', 'service_administratif') NOT NULL DEFAULT 'visiteur_medical',
    manager_id INT NULL,
    actif TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_users_manager FOREIGN KEY (manager_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_users_role (role),
    INDEX idx_users_manager (manager_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE types_frais (
    id INT AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(30) NOT NULL UNIQUE,
    libelle VARCHAR(100) NOT NULL,
    description VARCHAR(255) NULL,
    plafond_recommande DECIMAL(10, 2) NULL,
    actif TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE comptes_rendus (
    id INT AUTO_INCREMENT PRIMARY KEY,
    reference VARCHAR(30) NOT NULL UNIQUE,
    visiteur_id INT NOT NULL,
    responsable_id INT NULL,
    titre VARCHAR(150) NOT NULL,
    praticien_nom VARCHAR(150) NOT NULL,
    specialite VARCHAR(100) NOT NULL,
    date_visite DATE NOT NULL,
    lieu VARCHAR(150) NOT NULL,
    bilan TEXT NOT NULL,
    suites_a_donner TEXT NULL,
    statut ENUM('brouillon', 'soumis', 'valide', 'refuse') NOT NULL DEFAULT 'brouillon',
    commentaire_validation TEXT NULL,
    valide_par INT NULL,
    valide_le DATETIME NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_comptes_rendus_visiteur FOREIGN KEY (visiteur_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_comptes_rendus_responsable FOREIGN KEY (responsable_id) REFERENCES users(id) ON DELETE SET NULL,
    CONSTRAINT fk_comptes_rendus_validateur FOREIGN KEY (valide_par) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_comptes_rendus_visiteur (visiteur_id),
    INDEX idx_comptes_rendus_responsable (responsable_id),
    INDEX idx_comptes_rendus_statut (statut),
    INDEX idx_comptes_rendus_date (date_visite)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE frais (
    id INT AUTO_INCREMENT PRIMARY KEY,
    reference VARCHAR(30) NOT NULL UNIQUE,
    visiteur_id INT NOT NULL,
    type_frais_id INT NOT NULL,
    date_frais DATE NOT NULL,
    libelle VARCHAR(150) NOT NULL,
    quantite INT NOT NULL DEFAULT 1,
    montant_unitaire DECIMAL(10, 2) NOT NULL,
    montant_total DECIMAL(10, 2) NOT NULL,
    justificatif_ref VARCHAR(150) NULL,
    statut ENUM('saisie', 'soumise', 'validee', 'refusee', 'remboursee') NOT NULL DEFAULT 'saisie',
    commentaire_administratif TEXT NULL,
    traite_par INT NULL,
    traite_le DATETIME NULL,
    date_remboursement DATE NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_frais_visiteur FOREIGN KEY (visiteur_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_frais_type FOREIGN KEY (type_frais_id) REFERENCES types_frais(id),
    CONSTRAINT fk_frais_traite_par FOREIGN KEY (traite_par) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_frais_visiteur (visiteur_id),
    INDEX idx_frais_statut (statut),
    INDEX idx_frais_date (date_frais)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO users (id, login, password, nom, prenom, email, role, manager_id) VALUES
(1, 'rsector', '$2y$12$feEpAWYPy9.Krd4.FSVJpOLUW2b5bYfkfiZvAwmVKYP1pUYBNcAra', 'Morel', 'Sophie', 'sophie.morel@gsb.fr', 'responsable_secteur', NULL),
(2, 'sadmin', '$2y$12$feEpAWYPy9.Krd4.FSVJpOLUW2b5bYfkfiZvAwmVKYP1pUYBNcAra', 'Petit', 'Claire', 'claire.petit@gsb.fr', 'service_administratif', NULL),
(3, 'vmartin', '$2y$12$feEpAWYPy9.Krd4.FSVJpOLUW2b5bYfkfiZvAwmVKYP1pUYBNcAra', 'Martin', 'Luc', 'luc.martin@gsb.fr', 'visiteur_medical', 1),
(4, 'jlefevre', '$2y$12$feEpAWYPy9.Krd4.FSVJpOLUW2b5bYfkfiZvAwmVKYP1pUYBNcAra', 'Lefevre', 'Julie', 'julie.lefevre@gsb.fr', 'visiteur_medical', 1),
(5, 'tnguyen', '$2y$12$feEpAWYPy9.Krd4.FSVJpOLUW2b5bYfkfiZvAwmVKYP1pUYBNcAra', 'Nguyen', 'Thomas', 'thomas.nguyen@gsb.fr', 'visiteur_medical', 1);

INSERT INTO types_frais (id, code, libelle, description, plafond_recommande) VALUES
(1, 'REPAS', 'Repas', 'Repas pris lors des tournees', 25.00),
(2, 'KM', 'Deplacement', 'Kilometrage ou transport', 120.00),
(3, 'PEAGE', 'Peage et parking', 'Frais annexes de circulation', 40.00),
(4, 'HEBERG', 'Hebergement', 'Nuitee ou hotel', 130.00),
(5, 'MATERIEL', 'Petit materiel', 'Supports ou fournitures terrain', 60.00);

INSERT INTO comptes_rendus (id, reference, visiteur_id, responsable_id, titre, praticien_nom, specialite, date_visite, lieu, bilan, suites_a_donner, statut, commentaire_validation, valide_par, valide_le, created_at, updated_at) VALUES
(1, 'CRV-202603-001', 3, 1, 'Presentation du protocole cardio', 'Dr Bernard', 'Cardiologie', '2026-03-16', 'Lille', 'Presentation du nouveau protocole. Le praticien souhaite recevoir une synthese sur les effets secondaires frequents.', 'Envoyer une fiche recap et planifier un rappel la semaine prochaine.', 'brouillon', NULL, NULL, NULL, '2026-03-16 18:10:00', '2026-03-16 18:10:00'),
(2, 'CRV-202603-002', 3, 1, 'Suivi de cabinet groupe', 'Dr Leroy', 'Medecine generale', '2026-03-14', 'Roubaix', 'Retour positif sur les derniers supports remis. Questions sur la disponibilite des echantillons lors de la prochaine visite.', 'Verifier le stock d echantillons a demander via le mobile terrain.', 'soumis', NULL, NULL, NULL, '2026-03-14 17:20:00', '2026-03-17 08:15:00'),
(3, 'CRV-202603-003', 4, 1, 'Point trimestriel ORL', 'Dr Mace', 'ORL', '2026-03-12', 'Valenciennes', 'Le praticien souhaite comparer les profils patients entre deux gammes. Entretien complet et constructif.', 'Transmettre l argumentaire mis a jour avant le prochain rendez-vous.', 'refuse', 'Merci de preciser les suites prevues et de detailler les objections du praticien.', 1, '2026-03-13 09:30:00', '2026-03-12 19:00:00', '2026-03-13 09:30:00'),
(4, 'CRV-202603-004', 4, 1, 'Relance de praticiens inactifs', 'Dr Fournier', 'Pneumologie', '2026-03-10', 'Douai', 'Reprise de contact apres plusieurs mois. Le praticien accepte une nouvelle presentation produit au prochain trimestre.', 'Programmer une visite de suivi sur avril.', 'valide', 'Compte rendu clair et actionnable.', 1, '2026-03-11 08:10:00', '2026-03-10 18:25:00', '2026-03-11 08:10:00'),
(5, 'CRV-202603-005', 5, 1, 'Visite centre de sante', 'Dr Renaud', 'Diabetologie', '2026-03-11', 'Amiens', 'Le centre demande davantage de documentation patient et une demonstration plus courte pour les equipes infirmieres.', 'Prevoir une trame de demonstration adaptee a une reunion equipe.', 'soumis', NULL, NULL, NULL, '2026-03-11 18:40:00', '2026-03-17 11:05:00'),
(6, 'CRV-202603-006', 5, 1, 'Retour sur support numerique', 'Dr Colin', 'Rhumatologie', '2026-03-07', 'Beauvais', 'Le support numerique est bien recu mais le praticien prefere un format plus court. Besoin identifie sur la version imprimable.', 'Produire une version condensee pour la prochaine tournee.', 'valide', 'Validation sans reserve.', 1, '2026-03-08 10:05:00', '2026-03-07 17:30:00', '2026-03-08 10:05:00');

INSERT INTO frais (id, reference, visiteur_id, type_frais_id, date_frais, libelle, quantite, montant_unitaire, montant_total, justificatif_ref, statut, commentaire_administratif, traite_par, traite_le, date_remboursement, created_at, updated_at) VALUES
(1, 'FRA-202603-001', 3, 1, '2026-03-16', 'Repas avec praticien apres visite', 1, 21.40, 21.40, 'REC-4587', 'saisie', NULL, NULL, NULL, NULL, '2026-03-16 19:00:00', '2026-03-16 19:00:00'),
(2, 'FRA-202603-002', 3, 2, '2026-03-14', 'Deplacement inter-etablissements', 1, 84.50, 84.50, 'KM-0314', 'soumise', NULL, NULL, NULL, NULL, '2026-03-14 19:30:00', '2026-03-17 08:20:00'),
(3, 'FRA-202603-003', 4, 3, '2026-03-13', 'Peages et parking secteur Nord', 1, 26.80, 26.80, 'PK-1303', 'refusee', 'Le justificatif joint ne correspond pas au montant declare.', 2, '2026-03-14 10:15:00', NULL, '2026-03-13 18:00:00', '2026-03-14 10:15:00'),
(4, 'FRA-202603-004', 4, 4, '2026-03-09', 'Nuitee salon regional', 1, 118.00, 118.00, 'HOTEL-778', 'validee', 'Dossier complet, remboursement a programmer.', 2, '2026-03-10 11:00:00', NULL, '2026-03-09 20:10:00', '2026-03-10 11:00:00'),
(5, 'FRA-202603-005', 5, 1, '2026-03-08', 'Repas de tournee longue', 1, 18.90, 18.90, 'REP-998', 'remboursee', 'Remboursement emis sur le lot du 15 mars.', 2, '2026-03-15 09:00:00', '2026-03-15', '2026-03-08 19:10:00', '2026-03-15 09:00:00'),
(6, 'FRA-202603-006', 5, 5, '2026-03-12', 'Impression de supports patient', 2, 14.50, 29.00, 'SUP-202', 'soumise', NULL, NULL, NULL, NULL, '2026-03-12 18:35:00', '2026-03-17 10:00:00'),
(7, 'FRA-202603-007', 3, 3, '2026-03-05', 'Parking hopital', 1, 9.20, 9.20, 'PK-0305', 'remboursee', 'Traite avec le lot precedent.', 2, '2026-03-12 09:10:00', '2026-03-12', '2026-03-05 18:00:00', '2026-03-12 09:10:00'),
(8, 'FRA-202603-008', 4, 2, '2026-03-11', 'Kilometrage exceptionnel', 1, 97.30, 97.30, 'KM-0311', 'validee', 'Validation administrative sans observation.', 2, '2026-03-13 16:40:00', NULL, '2026-03-11 19:00:00', '2026-03-13 16:40:00');
