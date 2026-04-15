<?php
class connexionPDO{
    static function connectBD(){
        /*definir le type de connection entre prod ou test*/
        return connexionPDO::connexionTest();
    }


    private static function connexionProd(){
        try {
            $host='mysql-dataassoc.alwaysdata.net';
            $db='dataassoc_bd';
            $user='dataassoc';
            $pass = 'a33th@to3an2#';
            $charset = 'utf8mb4';
            $dsn = "mysql:host=$host;dbname=$db;charset=$charset";
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false

            ];
            return new PDO($dsn, $user, $pass, $options);
        } catch(PDOException $e) {
            $peutCharger = false;
            echo $e -> getMessage();
        }
    }
    private static function connexionTest(){
        try {
            $host='127.0.0.1';
            $db='dataassoc_bd';
            $user='root';
            $pass = 'root';
            $charset = 'utf8mb4';
            $dsn = "mysql:host=$host;dbname=$db;charset=$charset";
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false

            ];
            return new PDO($dsn, $user, $pass, $options);
        } catch(PDOException $e) {
            $peutCharger = false;
            echo $e -> getMessage();
        }
    }
}

?>