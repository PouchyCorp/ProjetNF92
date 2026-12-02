/* J'ai préférer creer un schema pour gérer la base puisque l'interface phpMyAdmin n'est pas pratique 
Je l'ai importé dans phpMyAdmin */


CREATE TABLE eleves (
    ideleve INT NOT NULL AUTO_INCREMENT,
    nom VARCHAR(30) NOT NULL,
    prenom VARCHAR(30) NOT NULL,
    dateNaiss DATE NOT NULL,
    dateInscription DATE NOT NULL,
    PRIMARY KEY (ideleve)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4; /* Vu sur stackoverflow pour regler un bug de caractères spéciaux */

CREATE TABLE themes (
    idtheme INT NOT NULL AUTO_INCREMENT,
    nom VARCHAR(30) NOT NULL,
    supprime BOOLEAN NOT NULL DEFAULT FALSE,
    descriptif TEXT NOT NULL,
    PRIMARY KEY (idtheme)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE seances (
    idseance INT NOT NULL AUTO_INCREMENT,
    DateSeance DATE NOT NULL,
    EffMax INT NOT NULL,
    idtheme INT NOT NULL,
    PRIMARY KEY (idseance),
    UNIQUE KEY unique_theme_jour (DateSeance, idtheme),
    CONSTRAINT fk_seance_theme FOREIGN KEY (idtheme) REFERENCES themes(idtheme)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE inscription (
    idseance INT NOT NULL,
    ideleve INT NOT NULL,
    note INT NULL DEFAULT NULL Nullable,
    PRIMARY KEY (idseance, ideleve),
    CONSTRAINT fk_inscription_seance FOREIGN KEY (idseance) REFERENCES seances(idseance),
    CONSTRAINT fk_inscription_eleve FOREIGN KEY (ideleve) REFERENCES eleves(ideleve)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
