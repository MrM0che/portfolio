-- Création de l'asso et de ses membres
INSERT INTO role VALUES (1, 'Admin'), (2, 'Membre du bureau'), (3, 'Membre');

INSERT INTO association VALUES (1, 'Rodez Rugby Club', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vestibulum mollis ex id enim fringilla semper nec non orci. Proin diam ligula, aliquet in dolor eget, tempus accumsan lectus. Nullam tempus lorem nisl, id accumsan mauris bibendum eget. Nulla tristique dapibus rhoncus. In ut lorem sed est aliquam varius in vitae orci. Ut quis finibus ante. Cras velit ex, mollis nec eros vitae, commodo ultrices mi. Donec egestas nisi eu leo tempus, vitae venenatis neque cursus. Curabitur semper auctor ipsum lobortis congue. Morbi venenatis, quam nec aliquam sollicitudin, nulla sem tempus purus, nec hendrerit velit leo et quam. Vestibulum purus lorem, aliquam nec nibh non, mattis auctor ante. Donec laoreet nulla sed dolor lacinia cursus.', '<p><h3>Politique de protection des données (RGPD)</h3><p data-path-to-node="4">L''association <b data-path-to-node="4" data-index-in-node="14">[Nom de l''Association]</b> s''engage à ce que la collecte et le traitement de vos données soient conformes au Règlement Général sur la Protection des Données (RGPD) et à la loi Informatique et Libertés.</p><h3>1. Responsable du traitement</h3><p data-path-to-node="6">Le responsable du traitement des données est l''association <b data-path-to-node="6" data-index-in-node="59">[Nom de l''Association]</b>, située au <b data-path-to-node="6" data-index-in-node="93">[Adresse du siège social]</b>, représentée par son/sa président(e).</p><h3>2. Données collectées</h3><p data-path-to-node="8">Nous collectons uniquement les informations nécessaires à la gestion de votre adhésion :</p><ul><li><span style="color: rgb(71, 85, 105); font-size: 1rem;">Identité :</span><span style="color: rgb(71, 85, 105); font-size: 1rem;"> Nom, prénom, date de naissance.</span></li><li><span style="color: rgb(71, 85, 105); font-size: 1rem;">Coordonnées :</span><span style="color: rgb(71, 85, 105); font-size: 1rem;"> Adresse postale, adresse e-mail, numéro de téléphone.</span></li><li><span style="color: rgb(71, 85, 105); font-size: 1rem;">Vie associative :</span><span style="color: rgb(71, 85, 105); font-size: 1rem;"> Date d''adhésion, montant de la cotisation, participation aux événements.</span></li></ul><h3>3. Pourquoi collectons-nous vos données ?</h3><p data-path-to-node="11">Vos données sont utilisées exclusivement pour :</p><ul><li><span style="color: rgb(71, 85, 105); font-size: 1rem;">La gestion administrative de vos adhésions et de vos cotisations.</span></li><li><span style="color: rgb(71, 85, 105); font-size: 1rem;">L''envoi d''informations liées à la vie de l''association (newsletters, convocations aux assemblées générales).</span></li><li><span style="color: rgb(71, 85, 105); font-size: 1rem;">L''organisation des activités et événements de l''association.</span></li></ul><blockquote data-path-to-node="13"><p data-path-to-node="13,0"><b data-path-to-node="13,0" data-index-in-node="0">Note :</b> Vos données ne sont jamais transmises, louées ou vendues à des tiers à des fins commerciales.</p></blockquote><h3>4. Durée de conservation</h3><p data-path-to-node="15">Vos données personnelles sont conservées pendant toute la durée de votre adhésion. En cas de démission ou de non-renouvellement, elles sont archivées pendant <b data-path-to-node="15" data-index-in-node="158">[Exemple : 3 ans]</b> avant d''être définitivement supprimées, sauf obligation légale de conservation (comptabilité).</p><h3>5. Vos droits</h3><p data-path-to-node="17">Conformément à la réglementation, vous disposez d''un droit d''<b data-path-to-node="17" data-index-in-node="61">accès</b>, de <b data-path-to-node="17" data-index-in-node="71">rectification</b>, d''<b data-path-to-node="17" data-index-in-node="88">opposition</b> et de <b data-path-to-node="17" data-index-in-node="105">suppression</b> de vos données.</p><p data-path-to-node="18">Pour exercer ces droits, il vous suffit de nous contacter :</p><b data-path-to-node="19,0,0" data-index-in-node="0" style="color: rgb(71, 85, 105); font-size: 1rem;"><ul><li><b data-path-to-node="19,0,0" data-index-in-node="0" style="color: rgb(71, 85, 105); font-size: 1rem;">Par e-mail :</b><span style="color: rgb(71, 85, 105); font-size: 1rem;"> [votre-email@exemple.com]</span></li><li><b data-path-to-node="19,1,0" data-index-in-node="0" style="color: rgb(71, 85, 105); font-size: 1rem;">Par courrier :</b><span style="color: rgb(71, 85, 105); font-size: 1rem;"> [Adresse de l''association]</span></li></ul></b><h3>6. Sécurité</h3><p data-path-to-node="21">Nous mettons en œuvre des mesures de sécurité techniques (mot de passe, site sécurisé en HTTPS) pour protéger vos données contre tout accès non autorisé.</p></p>', '0606060606', 'email@asso.fr', 'Rodez', '12000', '#0055FF', '#0044CC', '#e6ecfb', '#0F172A', '#475569', '#FFFFFF', '../uploads/logo/logo_6964ceb90ede5.jpg', TRUE);

INSERT INTO membre_asso (id_membre, nom, prenom, identifiant, mdp, num_tel, mail, id_role, id_association) VALUES
                                                                                                               (1, 'Admin', 'Système', 'admin', 'admin', 'admin', 'admin@rodez-rugby.com', 1, 1),
                                                                                                               (2, 'Doe', 'John', 'johndoe', '1234', '0601020304', 'john.doe@test.com', 2, 1),
                                                                                                               (3, 'Smith', 'Alice', 'asmith', '1234', '0611223344', 'alice.smith@test.com', 3, 1),
                                                                                                               (4, '', '', 'lucb', '1234', '', '', 3, 1),
                                                                                                               (5, 'Martin', 'Sophie', 'sophim', '1234', '0455443322', 'sophie.martin@test.com', 3, 1),
                                                                                                               (6, 'Dubois', 'Thomas', 'tdubois', '1234', '0677889900', 'thomas.dubois@test.com', 3, 1),
                                                                                                               (7, 'Leroy', 'Julie', 'jleroy', '1234', '0612345678', 'julie.leroy@test.com', 3, 1),
                                                                                                               (8, 'Moreau', 'Lucas', 'lmoreau', '1234', '0765432109', 'lucas.moreau@test.com', 3, 1),
                                                                                                               (9, 'Petit', 'Emma', 'epetit', '1234', '0698765432', 'emma.petit@test.com', 3, 1),
                                                                                                               (10, 'Garcia', 'Hugo', 'hgarcia', '1234', '0654321987', 'hugo.garcia@test.com', 3, 1);



-- Création du formulaire
INSERT INTO formulaire VALUES (1, 1, 'Formulaire Saison 2024-2025');

INSERT INTO rubrique VALUES (1, 1, 'Identité & Civil', 'Informations personnelles', 1);

INSERT INTO champ (id_champ, id_rubrique, libelle, type, obligatoire, position) VALUES
                                                                                    (1, 1, 'Date de naissance', 'date', TRUE, 1),
                                                                                    (2, 1, 'Adresse complète', 'text', TRUE, 2),
                                                                                    (3, 1, 'Ville', 'text', TRUE, 3);

INSERT INTO rubrique VALUES (2, 1, 'Infos Sportives', 'Détails sur la licence', 2);

INSERT INTO champ (id_champ, id_rubrique, libelle, type, obligatoire, position, options) VALUES
                                                                                             (4, 2, 'Catégorie', 'select', TRUE, 1, 'Sénior,Junior,Cadet,École de Rugby'),
                                                                                             (5, 2, 'Poste préféré', 'text', FALSE, 2, NULL),
                                                                                             (6, 2, 'Taille de maillot', 'select', TRUE, 3, 'S,M,L,XL,XXL');

INSERT INTO rubrique VALUES (3, 1, 'Documents', 'Pièces jointes obligatoires', 3);

INSERT INTO champ (id_champ, id_rubrique, libelle, type, obligatoire, position) VALUES
                                                                                    (7, 3, 'Certificat médical', 'file', TRUE, 1),
                                                                                    (8, 3, 'Photo d\'identité', 'file', FALSE, 2);

-- Remplissage des formulaires'

INSERT INTO formulaire_remplis (id_formulaire_remplis, id_membre, est_complet, date_creation, date_maj)
VALUES (1, 3, FALSE, '2024-01-15 10:00:00', '2024-06-20 14:30:00');

INSERT INTO formulaire_remplis (id_formulaire_remplis, id_membre, est_complet, date_creation, date_maj)
VALUES (3, 5, TRUE, '2024-11-01 11:45:00', '2024-11-02 09:00:00');

INSERT INTO formulaire_remplis (id_formulaire_remplis, id_membre, est_complet, date_creation, date_maj)
VALUES (4, 6, TRUE, NOW(), NOW());

INSERT INTO valeur_champ (id_formulaire_remplis, id_champ, valeur) VALUES
                                                                       (1, 1, '1995-05-12'),                  -- Date naissance
                                                                       (1, 2, '12 Rue des Lilas'),             -- Adresse
                                                                       (1, 3, 'Rodez'),                        -- Ville
                                                                       (1, 4, 'Sénior'),                       -- Catégorie
                                                                       (1, 5, 'Demi de mêlée'),                -- Poste
                                                                       (1, 6, 'M');                            -- Taille

INSERT INTO fichier_importer (id_formulaire_remplis, id_champ, chemin_fichier, nom_fichier) VALUES
    (1, 7, 'uploads/certif_alice.pdf', 'certificat_medical.pdf');

INSERT INTO valeur_champ (id_formulaire_remplis, id_champ, valeur) VALUES
                                                                       (3, 1, '1998-02-14'),
                                                                       (3, 2, 'Impasse du Stade'),
                                                                       (3, 3, 'Onet-le-Château'),
                                                                       (3, 4, 'Sénior'),
                                                                       (3, 5, 'Ailier'),
                                                                       (3, 6, 'S');

INSERT INTO valeur_champ (id_formulaire_remplis, id_champ, valeur) VALUES
                                                                       (4, 1, '1990-08-30'),
                                                                       (4, 2, 'Route de Millau'),
                                                                       (4, 3, 'Sébazac'),
                                                                       (4, 4, 'Sénior'),
                                                                       (4, 6, 'XL');

DELETE FROM champ WHERE type = 'file';

INSERT INTO rubrique (id_rubrique, id_formulaire, nom_rubrique, description, position)
VALUES (3, 1, 'Documents et Justificatifs', 'Formats acceptés : PDF, JPG, PNG', 3)
    ON DUPLICATE KEY UPDATE nom_rubrique = VALUES(nom_rubrique);

INSERT INTO champ (id_champ, id_rubrique, libelle, type, obligatoire, position, texte_aide) VALUES
                                                                                                (7, 3, 'Certificat médical', 'file', TRUE, 1, 'Datant de moins de 3 mois'),
                                                                                                (8, 3, 'Photo d\'identité', 'file', FALSE, 2, 'Format portrait, visage dégagé'),
                                                                                                (9, 3, 'Attestation Assurance', 'file', TRUE, 3, 'Responsabilité civile');
-- '

TRUNCATE TABLE fichier_importer;

INSERT INTO fichier_importer (id_formulaire_remplis, id_champ, chemin_fichier, nom_fichier)
VALUES (
           1,                              -- ID du formulaire remplis d'Alice
           7,                              -- ID du champ (Certificat médical)
           '../uploads/dummy_certif.pdf',  -- Chemin fictif (le fichier n'existe pas vraiment sur le disque, mais ça teste l'affichage)
           'certificat_2024_alice.pdf'     -- Nom affiché à l'écran
       );

INSERT INTO fichier_importer (id_formulaire_remplis, id_champ, chemin_fichier, nom_fichier)
VALUES (
           1,
           9,
           '../uploads/dummy_assurance.jpg',
           'maif_2024.jpg'
       );

INSERT INTO membre_asso (nom, prenom, identifiant, mdp, num_tel, mail, id_role, id_association)
VALUES ('Complet', 'Michel', 'michelcomplet', 'password123', '0699999999', 'michel.complet@test.com', 3, 1);

SET @id_membre = LAST_INSERT_ID();

INSERT INTO formulaire_remplis (id_membre, est_complet, date_creation, date_maj)
VALUES (@id_membre, 0, NOW(), NOW());

SET @id_form = LAST_INSERT_ID();

INSERT INTO valeur_champ (id_formulaire_remplis, id_champ, valeur)
SELECT
    @id_form,
    id_champ,
    CASE
        WHEN type = 'date' THEN '1990-06-15'
        WHEN type = 'email' THEN 'michel.complet@test.com'
        WHEN type = 'tel' THEN '0699999999'
        WHEN type = 'number' THEN '42'
        ELSE 'Ceci est une réponse de test' -- Pour text, textarea, select
        END
FROM champ
WHERE type != 'file';

INSERT INTO fichier_importer (id_formulaire_remplis, id_champ, nom_fichier, chemin_fichier, statut_validation)
SELECT
    @id_form,
    id_champ,
    'simulation_fichier.pdf',
    'uploads/dummy.pdf',
    'EN ATTENTE'
FROM champ
WHERE type = 'file';