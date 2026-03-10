<?php
session_start();
include_once 'TRAITEMENTS/fonctions.php';
global $pdo;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_table = $_POST['id_table'] ?? null;
    $nom_table = $_POST['nom_table'] ?? null;
    $nbre_place = $_POST['nbre_place'] ?? null;

    if ($id_table && $nom_table && $nbre_place) {
        try {
            $sql = "UPDATE tables_evenement 
                    SET nom_table = :nom_table, nbre_place = :nbre_place 
                    WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':nom_table' => $nom_table,
                ':nbre_place' => $nbre_place,
                ':id' => $id_table
            ]);

            $_SESSION['success'] = "La table a été modifiée avec succès.";
        } catch (PDOException $e) {
            $_SESSION['error'] = "Erreur lors de la modification : " . $e->getMessage();
        }
    } else {
        $_SESSION['error'] = "Veuillez remplir tous les champs.";
    }

    // Redirection vers la page des tables
    header("Location: tables.php?id_table=" . $id_table);
    exit;
} else {
    $_SESSION['error'] = "Requête invalide.";
    header("Location: tables.php");
    exit;
}
?>