<?php

    require("./configBd.php");

    $filename = 'save_' . date('Y-m-d_H-i') . '.sql';

    // Headers pour le téléchargement
    header('Content-Type: application/sql');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    header('Pragma: no-cache');

    try {
        $pdo = connexion();
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        die("Erreur de connexion : " . $e->getMessage());
    }

    $output = fopen('php://output', 'w');

    // En-tête global
    fwrite($output, "-- Export SQL Complet (Tables + Fonctions) - " . date('d/m/Y H:i') . "\n");
    fwrite($output, "SET SQL_MODE = \"NO_AUTO_VALUE_ON_ZERO\";\n");
    fwrite($output, "SET time_zone = \"+00:00\";\n");
    fwrite($output, "SET FOREIGN_KEY_CHECKS = 0;\n\n"); // Désactive la vérification des clés

    $tables = [];
    $query = $pdo->query('SHOW TABLES');
    while ($row = $query->fetch(PDO::FETCH_NUM)) { $tables[] = $row[0]; }

    foreach ($tables as $table) {
        fwrite($output, "-- Structure de la table `$table`\n");
        fwrite($output, "DROP TABLE IF EXISTS `$table`;\n");

        $create = $pdo->query("SHOW CREATE TABLE `$table`")->fetch();
        fwrite($output, $create['Create Table'] . ";\n\n");

        fwrite($output, "-- Données de la table `$table`\n");
        $rows = $pdo->query("SELECT * FROM `$table`");

        while ($row = $rows->fetch(PDO::FETCH_NUM)) {
            $vals = [];
            foreach ($row as $val) {
                if ($val === null) $vals[] = "NULL";
                elseif (is_numeric($val)) $vals[] = $val;
                else $vals[] = "'" . addslashes(str_replace(["\n", "\r"], ["\\n", "\\r"], $val)) . "'";
            }
            fwrite($output, "INSERT INTO `$table` VALUES (" . implode(', ', $vals) . ");\n");
        }
        fwrite($output, "\n");
    }


    $routines = [
        'FUNCTION'  => 'SHOW FUNCTION STATUS WHERE Db = ?',
        'PROCEDURE' => 'SHOW PROCEDURE STATUS WHERE Db = ?'
    ];

    foreach ($routines as $type => $sql_list) {
        $stmt = $pdo->prepare($sql_list);
        $stmt->execute(['gestion_associations']);

        while ($row = $stmt->fetch()) {
            $name = $row['Name'];

            fwrite($output, "-- Structure de la $type `$name`\n");

            fwrite($output, "DROP $type IF EXISTS `$name`;\n");

            fwrite($output, "DELIMITER $$\n");

            $create_q = $pdo->query("SHOW CREATE $type `$name`")->fetch();

            $create_code = $create_q["Create " . ucfirst(strtolower($type))];

            fwrite($output, $create_code . "$$\n");

            fwrite($output, "DELIMITER ;\n\n");
        }
    }

    fwrite($output, "SET FOREIGN_KEY_CHECKS = 1;\n");
    fclose($output);
    exit;
