<?php
    //definition de variable constantes pour la connection 
    define('HOST', 'localhost');
    define('DBNAME', 'atech_libala');
    define('USER', 'root');
    define('PASS', '');

    //connection a la base de donnees
    try {
        $pdo = new PDO("mysql:host=".HOST.";dbname=".DBNAME, USER, PASS);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $pdo;
    }catch (PDOException $e) {
        echo "Erreur de connexion à la base de données : " . $e->getMessage();
        return null;
    }

    //

?>