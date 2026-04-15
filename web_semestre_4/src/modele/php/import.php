<?php
session_start();
require('configBd.php');

if (!isset($_SESSION['isConnect']) || !$_SESSION['isConnect']) {
    header('Location: ../../index.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['sql_file'])) {

    if ($_FILES['sql_file']['error'] !== UPLOAD_ERR_OK) {
        header('Location: ../../pages/personalisationSite.php?error=Erreur lors du téléchargement');
        exit();
    }

    $ext = pathinfo($_FILES['sql_file']['name'], PATHINFO_EXTENSION);
    if ($ext !== 'sql') {
        header('Location: ../../pages/personalisationSite.php?error=Le fichier doit être au format .sql');
        exit();
    }

    try {
        $pdo = connexion();

        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        set_time_limit(0);

        $sqlScript = file_get_contents($_FILES['sql_file']['tmp_name']);

        if (empty($sqlScript)) {
            throw new Exception("Le fichier est vide.");
        }

        $pdo->exec($sqlScript);

        header('Location: ../../pages/personalisationSite.php?success=Importation réussie avec succès');
        exit();

    } catch (PDOException $e) {
        $msg = "Erreur SQL : " . $e->getMessage();
        header('Location: ../../pages/personalisationSite.php?error=' . urlencode($msg));
    } catch (Exception $e) {
        $msg = "Erreur : " . $e->getMessage();
        header('Location: ../../pages/personalisationSite.php?error=' . urlencode($msg));
    }

} else {
    header('Location: ../../pages/personalisationSite.php');
}
?>