DROP DATABASE IF EXISTS gestion_associations;

CREATE DATABASE IF NOT EXISTS gestion_associations;

USE gestion_associations;

CREATE TABLE association (
                             id_association INT AUTO_INCREMENT PRIMARY KEY,
                             nom VARCHAR(30) NOT NULL,
                             a_propos TEXT,
                             mentions_legales TEXT,
                             num_tel CHAR(10),
                             email VARCHAR(255),
                             ville VARCHAR(55),
                             code_postal VARCHAR(5),
                             couleur_principale1 VARCHAR(10),
                             couleur_principale2 VARCHAR(10),
                             couleur_principale3 VARCHAR(10),
                             couleur_secondaire1 VARCHAR(10),
                             couleur_secondaire2 VARCHAR(10),
                             couleur_secondaire3 VARCHAR(10),
                             logo VARCHAR(255),
                             est_personnalise BOOLEAN DEFAULT FALSE
);

CREATE TABLE role (
                      id_role INT AUTO_INCREMENT PRIMARY KEY,
                      role VARCHAR(20) NOT NULL
);

CREATE TABLE membre_asso (
                             id_membre INT AUTO_INCREMENT PRIMARY KEY,
                             nom VARCHAR(30) NOT NULL,
                             prenom VARCHAR(20) NOT NULL,
                             identifiant VARCHAR(20) NOT NULL UNIQUE,
                             mdp VARCHAR(255) NOT NULL,
                             num_tel CHAR(10),
                             mail VARCHAR(50),
                             id_role INT,
                             id_association INT,

                             CONSTRAINT fk_membre_role
                                 FOREIGN KEY (id_role) REFERENCES role(id_role)
                                     ON DELETE RESTRICT,

                             CONSTRAINT fk_membre_asso
                                 FOREIGN KEY (id_association) REFERENCES association(id_association)
                                     ON DELETE CASCADE
);

CREATE TABLE formulaire (
                            id_formulaire INT AUTO_INCREMENT PRIMARY KEY,
                            id_association INT NOT NULL,
                            nom VARCHAR(30) NOT NULL,

                            CONSTRAINT fk_formulaire_asso
                                FOREIGN KEY (id_association) REFERENCES association(id_association)
                                    ON DELETE CASCADE
);

CREATE TABLE rubrique (
                          id_rubrique INT AUTO_INCREMENT PRIMARY KEY,
                          id_formulaire INT NOT NULL,
                          nom_rubrique VARCHAR(255) NOT NULL,
                          description TEXT,
                          position INT NOT NULL,

                          CONSTRAINT fk_rubrique_formulaire
                              FOREIGN KEY (id_formulaire) REFERENCES formulaire(id_formulaire)
                                  ON DELETE CASCADE
);

CREATE TABLE champ (
                       id_champ INT AUTO_INCREMENT PRIMARY KEY,
                       id_rubrique INT NOT NULL,
                       libelle VARCHAR(255) NOT NULL,
                       type VARCHAR(50) NOT NULL,  -- text, email, number, select, checkbox, file…
                       obligatoire BOOLEAN DEFAULT FALSE,
                       position INT NOT NULL,
                       options TEXT,               -- pour select/radio
                       texte_aide TEXT,
                       nb_max_fichier INT DEFAULT 0,

                       CONSTRAINT fk_champ_rubrique
                           FOREIGN KEY (id_rubrique) REFERENCES rubrique(id_rubrique)
                               ON DELETE CASCADE
);

CREATE TABLE formulaire_remplis (
                                    id_formulaire_remplis INT AUTO_INCREMENT PRIMARY KEY,
                                    id_membre INT NOT NULL,
                                    est_complet BOOLEAN DEFAULT FALSE,
                                    date_creation DATETIME,
                                    date_maj DATETIME,

                                    CONSTRAINT fk_form_remplis_utilisateur
                                        FOREIGN KEY (id_membre) REFERENCES membre_asso(id_membre)
                                            ON DELETE CASCADE
);

CREATE TABLE valeur_champ (
                              id_valeur INT AUTO_INCREMENT PRIMARY KEY,
                              id_formulaire_remplis INT NOT NULL,
                              id_champ INT NOT NULL,
                              valeur TEXT,

                              CONSTRAINT fk_valeur_formulaire_remplis
                                  FOREIGN KEY (id_formulaire_remplis) REFERENCES formulaire_remplis(id_formulaire_remplis)
                                      ON DELETE CASCADE,

                              CONSTRAINT fk_valeur_champ
                                  FOREIGN KEY (id_champ) REFERENCES champ(id_champ)
                                      ON DELETE CASCADE
);

CREATE TABLE fichier_importer (
                                  id_fichier INT AUTO_INCREMENT PRIMARY KEY,
                                  id_formulaire_remplis INT NOT NULL,
                                  id_champ INT NOT NULL,
                                  chemin_fichier VARCHAR(255) NOT NULL,
                                  nom_fichier VARCHAR(255) NOT NULL,
                                  statut_validation ENUM('EN ATTENTE', 'VALIDE', 'REFUSE', 'NON FOURNI') DEFAULT 'NON FOURNI',
                                  motif_refus VARCHAR(255) NULL,

                                  CONSTRAINT fk_fichier_formulaire_remplis
                                      FOREIGN KEY (id_formulaire_remplis) REFERENCES formulaire_remplis(id_formulaire_remplis)
                                          ON DELETE CASCADE,

                                  CONSTRAINT fk_fichier_champ
                                      FOREIGN KEY (id_champ) REFERENCES champ(id_champ)
                                          ON DELETE CASCADE
);

ALTER TABLE valeur_champ ADD UNIQUE KEY unique_champ_par_formulaire (id_formulaire_remplis, id_champ);

-- Fonction pour générer une chaîne aléatoire pour l'identifiant et le mot de passe d'un membre
DROP FUNCTION IF EXISTS generer_mdp_fort;
DELIMITER //

CREATE FUNCTION generer_mdp_fort(longueur INT) RETURNS VARCHAR(255)
    NO SQL
BEGIN
    DECLARE v_lower   VARCHAR(26) DEFAULT 'abcdefghijklmnopqrstuvwxyz';
    DECLARE v_upper   VARCHAR(26) DEFAULT 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
    DECLARE v_digit   VARCHAR(10) DEFAULT '0123456789';
    DECLARE v_special VARCHAR(20) DEFAULT '!#$%&*+/.-_()';
    DECLARE v_all     VARCHAR(100);

    DECLARE v_temp    VARCHAR(255) DEFAULT '';
    DECLARE v_result  VARCHAR(255) DEFAULT '';
    DECLARE v_pos     INT;

    -- Longueur minimum de 4 pour avoir au moins 1 de chaque
    IF longueur < 4 THEN
        SET longueur = 4;
END IF;

    SET v_temp = CONCAT(v_temp, SUBSTRING(v_lower,   FLOOR(1 + RAND() * 26), 1));
    SET v_temp = CONCAT(v_temp, SUBSTRING(v_upper,   FLOOR(1 + RAND() * 26), 1));
    SET v_temp = CONCAT(v_temp, SUBSTRING(v_digit,   FLOOR(1 + RAND() * 10), 1));
    SET v_temp = CONCAT(v_temp, SUBSTRING(v_special, FLOOR(1 + RAND() * CHAR_LENGTH(v_special)), 1));

    -- Complétion du mot de passe avec des caractères aléatoires
    SET v_all = CONCAT(v_lower, v_upper, v_digit, v_special);

    WHILE CHAR_LENGTH(v_temp) < longueur DO
        SET v_temp = CONCAT(v_temp, SUBSTRING(v_all, FLOOR(1 + RAND() * CHAR_LENGTH(v_all)), 1));
END WHILE;

    WHILE CHAR_LENGTH(v_temp) > 0 DO
        SET v_pos = FLOOR(1 + RAND() * CHAR_LENGTH(v_temp));
        SET v_result = CONCAT(v_result, SUBSTRING(v_temp, v_pos, 1));
        SET v_temp = CONCAT(SUBSTRING(v_temp, 1, v_pos - 1), SUBSTRING(v_temp, v_pos + 1));
END WHILE;

RETURN v_result;
END//

DELIMITER ;


-- Trigger pour générer automatiquement l'identifiant et le mot de passe d'un membre avant insertion
DROP TRIGGER IF EXISTS trg_creation_membre_auto;
DELIMITER //

CREATE TRIGGER trg_creation_membre_auto
    BEFORE INSERT ON membre_asso
    FOR EACH ROW
BEGIN
    -- Génération de l'identifiant s'il n'est pas fourni (ex: user_XyZ12)
    IF NEW.identifiant IS NULL OR NEW.identifiant = '' THEN
        SET NEW.identifiant = CONCAT('user_', generer_mdp_fort(5));
END IF;

-- Génération du mot de passe s'il n'est pas fourni (8 caractères)
IF NEW.mdp IS NULL OR NEW.mdp = '' THEN
        SET NEW.mdp = generer_mdp_fort(8);
END IF;
END//

DELIMITER ;

-- Fonction modifier les valeur du profil d'un user
DROP FUNCTION IF EXISTS modifier_information_membre;
DELIMITER //

CREATE FUNCTION modifier_information_membre(
    p_id_user INT,
    p_nom VARCHAR(255),
    p_prenom VARCHAR(255),
    p_identifiant VARCHAR(50),
    p_mdp VARCHAR(255),
    p_mdpConfirm VARCHAR(255),
    p_tel VARCHAR(20),
    p_email VARCHAR(255)
)
    RETURNS BOOLEAN
    MODIFIES SQL DATA
    DETERMINISTIC
BEGIN
    DECLARE p_succes BOOLEAN DEFAULT TRUE;

    -- Vérification des champs obligatoires
    IF (p_nom IS NULL OR TRIM(p_nom) = '') OR
       (p_prenom IS NULL OR TRIM(p_prenom) = '') OR
       (p_identifiant IS NULL OR TRIM(p_identifiant) = '') OR
       (p_tel IS NULL OR TRIM(p_tel) = '') OR
       (p_email IS NULL OR TRIM(p_email) = '') THEN
       SET p_succes = FALSE;
END IF;

        -- Vérification longueur identifiant
    IF CHAR_LENGTH(p_identifiant) < 4 THEN
        SET p_succes = FALSE;
END IF;

    -- Logique Mot de passe (nettoyée pour éviter les doublons)
    IF p_mdp IS NOT NULL AND TRIM(p_mdp) <> '' THEN
        IF CHAR_LENGTH(p_mdp) < 8 OR CHAR_LENGTH(p_mdp) > 16 THEN
            SET p_succes = FALSE;
END IF;

        IF BINARY p_mdp <> BINARY p_mdpConfirm THEN
            SET p_succes = FALSE;
END IF;
END IF;

        -- Regex Email
    IF NOT (p_email REGEXP '^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$') THEN
        SET p_succes = FALSE;
END IF;

        -- Regex Téléphone
    IF NOT (p_tel REGEXP '^(0[1-9])[0-9]{8}$') THEN
        SET p_succes = FALSE;
END IF;

    -- Exécution de l'UPDATE si tout est valide
    IF p_succes THEN
        IF p_mdp IS NOT NULL AND TRIM(p_mdp) <> '' THEN
UPDATE membre_asso
SET nom = p_nom,
    prenom = p_prenom,
    identifiant = p_identifiant,
    mdp = p_mdp,
    num_tel = p_tel,
    mail = p_email
WHERE membre_asso.id_membre = p_id_user;
ELSE
UPDATE membre_asso
SET nom = p_nom,
    prenom = p_prenom,
    identifiant = p_identifiant,
    num_tel = p_tel,
    mail = p_email
WHERE membre_asso.id_membre = p_id_user;
END IF;
END IF;

RETURN p_succes;
END//
DELIMITER ;

-- Fonction pour modifier les valeurs du profil de l'association
DROP FUNCTION IF EXISTS modifier_information_asso;
DELIMITER //

CREATE FUNCTION modifier_information_asso(
    p_id_asso INT,
    p_nom VARCHAR(255),
    p_aPropos TEXT,
    p_mentions TEXT,
    p_tel VARCHAR(20),
    p_email VARCHAR(255),
    p_ville VARCHAR(255),
    p_codePostal VARCHAR(10),
    p_couleur_p1 VARCHAR(7),
    p_couleur_p2 VARCHAR(7),
    p_couleur_p3 VARCHAR(7),
    p_couleur_s1 VARCHAR(7),
    p_couleur_s2 VARCHAR(7),
    p_couleur_s3 VARCHAR(7),
    p_logo VARCHAR(255)
)
    RETURNS BOOLEAN
    MODIFIES SQL DATA
    DETERMINISTIC
BEGIN
    DECLARE p_succes BOOLEAN DEFAULT TRUE;


    IF (p_nom IS NULL OR TRIM(p_nom) = '') OR
        (p_aPropos IS NULL OR TRIM(p_aPropos) = '') OR
        (p_mentions IS NULL OR TRIM(p_mentions) = '') OR
        (p_ville IS NULL OR TRIM(p_ville) = '') OR
        (p_codePostal IS NULL OR TRIM(p_codePostal) = '') OR
        (p_email IS NULL OR TRIM(p_email) = '') OR
        (p_tel IS NULL OR TRIM(p_tel) = '') THEN
        SET p_succes = FALSE;
END IF;


    IF CHAR_LENGTH(TRIM(p_nom)) < 2 THEN
       SET p_succes = FALSE;
END IF;


    IF CHAR_LENGTH(TRIM(p_aPropos)) < 20 THEN
       SET p_succes = FALSE;
END IF;


    IF CHAR_LENGTH(TRIM(p_mentions)) < 20 THEN
       SET p_succes = FALSE;
END IF;


    IF NOT (p_codePostal REGEXP '^[0-9]{5}$') THEN
       SET p_succes = FALSE;
END IF;


    IF NOT (p_tel REGEXP '^[0-9]{10}$') THEN
       SET p_succes = FALSE;
END IF;


    IF NOT (p_email REGEXP '^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$') THEN
       SET p_succes = FALSE;
END IF;

    IF NOT (p_logo REGEXP '^\\.\\./uploads/logo/logo_[a-f0-9]{13}\\.(jpg|jpeg|png|gif)$') THEN
            SET p_succes = FALSE;
END IF;


   IF (p_couleur_p1 IS NULL OR NOT p_couleur_p1 REGEXP '^#[a-fA-F0-9]{6}$') OR
      (p_couleur_p2 IS NULL OR NOT p_couleur_p2 REGEXP '^#[a-fA-F0-9]{6}$') OR
      (p_couleur_p3 IS NULL OR NOT p_couleur_p3 REGEXP '^#[a-fA-F0-9]{6}$') OR
      (p_couleur_s1 IS NULL OR NOT p_couleur_s1 REGEXP '^#[a-fA-F0-9]{6}$') OR
      (p_couleur_s2 IS NULL OR NOT p_couleur_s2 REGEXP '^#[a-fA-F0-9]{6}$') OR
      (p_couleur_s3 IS NULL OR NOT p_couleur_s3 REGEXP '^#[a-fA-F0-9]{6}$') THEN
      SET p_succes = FALSE;
END IF;

    IF p_succes THEN
UPDATE association
SET nom = p_nom,
    a_propos = p_aPropos,
    mentions_legales = p_mentions,
    num_tel = p_tel,
    email = p_email,
    ville = p_ville,
    code_postal = p_codePostal,
    couleur_principale1 = p_couleur_p1,
    couleur_principale2 = p_couleur_p2,
    couleur_principale3 = p_couleur_p3,
    couleur_secondaire1 = p_couleur_s1,
    couleur_secondaire2 = p_couleur_s2,
    couleur_secondaire3 = p_couleur_s3,
    logo = p_logo,
    est_personnalise = TRUE
WHERE association.id_association = p_id_asso;
END IF;

RETURN p_succes;
END//
DELIMITER ;

-- Triggers pour gérer les dates de création et de mise à jour dans la table formulaire_remplis
DROP TRIGGER IF EXISTS date_creation_form_remplis;
DELIMITER //

CREATE TRIGGER date_creation_form_remplis
    BEFORE INSERT ON formulaire_remplis
    FOR EACH ROW
BEGIN
    -- Si la colonne est NULL ou non spécifiée, définit la date de création
    IF NEW.date_creation IS NULL THEN
        SET NEW.date_creation = NOW();
END IF;

IF NEW.date_maj IS NULL THEN
        SET NEW.date_maj = NOW();
END IF;
END//

DELIMITER ;


DROP TRIGGER IF EXISTS maj_date_form_remplis;
DELIMITER //

CREATE TRIGGER maj_date_form_remplis
    BEFORE UPDATE ON formulaire_remplis
    FOR EACH ROW
BEGIN
    SET NEW.date_maj = NOW();

    SET NEW.date_creation = OLD.date_creation;
END//

DELIMITER ;

DROP TRIGGER IF EXISTS reset_validation_suppression_fichier;
DELIMITER //

CREATE TRIGGER reset_validation_suppression_fichier
    AFTER DELETE ON fichier_importer
    FOR EACH ROW
BEGIN
    UPDATE formulaire_remplis
    SET est_complet = 0, date_maj = NOW()
    WHERE id_formulaire_remplis = OLD.id_formulaire_remplis;
END;
//

DELIMITER ;

DROP TRIGGER IF EXISTS reset_validation_modif_texte;
DELIMITER //

CREATE TRIGGER reset_validation_modif_texte
    AFTER UPDATE ON valeur_champ
    FOR EACH ROW
BEGIN
    IF (NEW.valeur IS NULL OR TRIM(NEW.valeur) = '') THEN
    UPDATE formulaire_remplis
    SET est_complet = 0, date_maj = NOW()
    WHERE id_formulaire_remplis = NEW.id_formulaire_remplis;
END IF;
END;
//

DELIMITER ;

DROP TRIGGER IF EXISTS invalider_dossier_apres_ajout_fichier;
DELIMITER //
-- Invalide le dossier du membre lorsque l'on modifie un fichier
CREATE TRIGGER invalider_dossier_apres_ajout_fichier
    AFTER INSERT ON fichier_importer
    FOR EACH ROW
BEGIN
    -- Dès qu'un fichier est ajouté, on passe le dossier complet à 0 (Incomplet)
    UPDATE formulaire_remplis
    SET est_complet = 0, date_maj = NOW()
    WHERE id_formulaire_remplis = NEW.id_formulaire_remplis;
END;
//

DELIMITER ;


-- Requete pour lancer les trigger de correction des statuts des formulaires actuellement incohérents
UPDATE formulaire_remplis fr
SET fr.est_complet = 0
WHERE fr.est_complet = 1
  AND (
    -- Cas 1 : Il manque des fichiers obligatoires
    EXISTS (
        SELECT 1 FROM champ c
                          LEFT JOIN fichier_importer fi ON c.id_champ = fi.id_champ AND fi.id_formulaire_remplis = fr.id_formulaire_remplis
        WHERE c.type = 'file' AND c.obligatoire = 1
          AND (fi.chemin_fichier IS NULL OR fi.chemin_fichier = '')
    )
        OR
        -- Cas 2 : Il manque des textes obligatoires
    EXISTS (
        SELECT 1 FROM champ c
                          LEFT JOIN valeur_champ vc ON c.id_champ = vc.id_champ AND vc.id_formulaire_remplis = fr.id_formulaire_remplis
        WHERE c.type != 'file' AND c.obligatoire = 1
        AND (vc.valeur IS NULL OR TRIM(vc.valeur) = '')
    )
    );