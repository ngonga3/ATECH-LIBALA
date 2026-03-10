<?php
session_start();
include_once 'TRAITEMENTS/fonctions.php';
$organisateur = $_SESSION['user_id'];
global $pdo;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['modifierInvite'])) {
    $id_invite   = $_POST['id_invite'] ?? null;
    $appellation = $_POST['appellation'] ?? null;
    $nom         = $_POST['nom'] ?? null;
    $prenom      = $_POST['prenom'] ?? null;
    $id_table    = $_POST['id_table'] ?? null;
    $nb_reel     = $_POST['nb_reel'] ?? null;
    $telephone   = $_POST['telephone'] ?? null;

    if ($id_invite && $appellation && $nom && $prenom) {
        try {
            $sql = "UPDATE invites 
                    SET appellation = :appellation, 
                        nom = :nom, 
                        prenom = :prenom, 
                        table_invite = :table_invite, 
                        nb_reel = :nb_reel, 
                        telephone = :telephone
                     WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':appellation' => $appellation,
                ':nom'         => $nom,
                ':prenom'      => $prenom,
                ':table_invite'    => $id_table, // 👈 cohérence corrigée
                ':nb_reel'     => $nb_reel,
                ':telephone'   => $telephone,
                ':id'          => $id_invite
            ]);

            $_SESSION['success'] = "Invité modifié avec succès ✅.";
        } catch (PDOException $e) {
            $_SESSION['error'] = "Erreur lors de la modification : " . $e->getMessage();
        }
    } else {
        $_SESSION['error'] = "Veuillez remplir les champs obligatoires.";
    }

    header("Location: invites.php");
    exit;
} else {
    $_SESSION['error'] = "Requête invalide.";
    header("Location: invites.php");
    exit;
}

?>