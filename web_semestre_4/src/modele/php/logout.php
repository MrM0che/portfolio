<?php
    session_start();
    session_destroy();

    // Redirection vers la page de connexion
    header("Location: ../../index.php");
    exit();

?>