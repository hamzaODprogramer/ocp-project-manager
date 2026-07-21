CREATE DATABASE IF NOT EXISTS stage_ocp DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE stage_ocp;

CREATE TABLE admin (
    id_admin INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(255) NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO admin (username, password, email) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@ocp.ma');

CREATE TABLE ville (
    id_ville INT AUTO_INCREMENT PRIMARY KEY,
    nom_ville VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO ville (nom_ville) VALUES
('Casablanca'), ('Rabat'), ('Marrakech'), ('Fès'), ('Tanger'),
('Agadir'), ('Meknès'), ('Oujda'), ('Kénitra'), ('Safi');

CREATE TABLE employe (
    cin_employe VARCHAR(20) PRIMARY KEY,
    nom_employe VARCHAR(255) NOT NULL,
    prenom_employe VARCHAR(255) NOT NULL,
    sex_employe VARCHAR(10) NOT NULL,
    poste_employe VARCHAR(255) NOT NULL,
    date_naissance_ DATE DEFAULT NULL,
    lieu_naissance_ VARCHAR(255) DEFAULT NULL,
    telephone_employe VARCHAR(20) DEFAULT NULL,
    email_employe VARCHAR(255) DEFAULT NULL,
    adresse_employe TEXT DEFAULT NULL,
    image_employe VARCHAR(255) DEFAULT NULL,
    etat_employe TINYINT(1) DEFAULT 0,
    date_ajoute_employe TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE compte (
    cin_employe VARCHAR(20) PRIMARY KEY,
    username_compte VARCHAR(255) NOT NULL,
    password_compte VARCHAR(255) NOT NULL,
    email_compte VARCHAR(255) NOT NULL,
    FOREIGN KEY (cin_employe) REFERENCES employe(cin_employe) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE projet (
    id_projet INT AUTO_INCREMENT PRIMARY KEY,
    cin_employe VARCHAR(20) DEFAULT NULL,
    titre_projet VARCHAR(255) NOT NULL,
    date_debut_projet_ DATE DEFAULT NULL,
    date_fin_projet DATE DEFAULT NULL,
    budget_ DECIMAL(15,2) DEFAULT NULL,
    description_projet_ TEXT DEFAULT NULL,
    image_projet VARCHAR(255) DEFAULT NULL,
    etat_projet TINYINT(1) DEFAULT 0,
    rapport_projet TEXT DEFAULT NULL,
    date_ajoute_projet TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (cin_employe) REFERENCES employe(cin_employe) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE tache (
    id_tache INT AUTO_INCREMENT PRIMARY KEY,
    id_projet INT NOT NULL,
    titre_tache VARCHAR(255) NOT NULL,
    rang_tache INT DEFAULT NULL,
    duree__tache VARCHAR(50) DEFAULT NULL,
    description_tache TEXT DEFAULT NULL,
    etat_tache TINYINT(1) DEFAULT 0,
    heure_debut_tache TIME DEFAULT NULL,
    heure_fin_tache TIME DEFAULT NULL,
    date_ajoute_tache TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_projet) REFERENCES projet(id_projet) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE travail (
    cin_employe VARCHAR(20) NOT NULL,
    id_tache INT NOT NULL,
    PRIMARY KEY (cin_employe, id_tache),
    FOREIGN KEY (cin_employe) REFERENCES employe(cin_employe) ON DELETE CASCADE,
    FOREIGN KEY (id_tache) REFERENCES tache(id_tache) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE rapport_tache (
    cin_employe VARCHAR(20) NOT NULL,
    id_tache INT NOT NULL,
    rapport_ TEXT DEFAULT NULL,
    date_ajoute_rapport TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (cin_employe, id_tache),
    FOREIGN KEY (cin_employe) REFERENCES employe(cin_employe) ON DELETE CASCADE,
    FOREIGN KEY (id_tache) REFERENCES tache(id_tache) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE message (
    id_message_ INT AUTO_INCREMENT PRIMARY KEY,
    emetteur VARCHAR(20) NOT NULL,
    recepteur VARCHAR(20) NOT NULL,
    message TEXT NOT NULL,
    date_message TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (emetteur) REFERENCES employe(cin_employe) ON DELETE CASCADE,
    FOREIGN KEY (recepteur) REFERENCES employe(cin_employe) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE notification (
    id_notif INT AUTO_INCREMENT PRIMARY KEY,
    type_notif VARCHAR(20) NOT NULL,
    cin_employe VARCHAR(20) DEFAULT NULL,
    message_notif TEXT NOT NULL,
    icon_notif VARCHAR(100) DEFAULT NULL,
    date_notif TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (cin_employe) REFERENCES employe(cin_employe) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE histoire_projet (
    id_histoire_projet INT AUTO_INCREMENT PRIMARY KEY,
    cin_employe VARCHAR(20) DEFAULT NULL,
    nom_projet VARCHAR(255) DEFAULT NULL,
    date_debut DATE DEFAULT NULL,
    date_fin DATE DEFAULT NULL,
    FOREIGN KEY (cin_employe) REFERENCES employe(cin_employe) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE histoire_tache (
    id_histoire_tache INT AUTO_INCREMENT PRIMARY KEY,
    cin_employe VARCHAR(20) DEFAULT NULL,
    id_projet INT DEFAULT NULL,
    nom_tache VARCHAR(255) DEFAULT NULL,
    duree_tache VARCHAR(50) DEFAULT NULL,
    FOREIGN KEY (cin_employe) REFERENCES employe(cin_employe) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
