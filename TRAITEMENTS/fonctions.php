<?php
include_once 'connection.php';

//la fonction pour générer le mot de passe
function generatePassword($nom, $prenom) {
    $letters = strtoupper(substr($nom, 0, 1)) . strtoupper(substr($prenom, 0, 1));
    $randomNumber = rand(1000, 9999);
    return $letters . strval($randomNumber);
}


//la fonction pour générer le username avec le radical 'Organ'
function generateUsername($nom, $prenom) {
    $username = "Org".strtolower(substr($nom, 0, 2) . substr($prenom, 0, 3));
    return $username;
}
// Function to create a new organisateur
function creerOrganisateur($nom, $prenom, $username, $mtpass, $telephone, $role) {
    global $pdo;
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $stmt = $pdo->prepare("INSERT INTO organisateur (nom, prenom, username, mtpass, telephone, role) VALUES (?, ?, ?, ?, ?, ?)");
    if ($stmt->execute([$nom, $prenom, $username, $mtpass, $telephone, $role])) {
        $_SESSION['success_message'] = "Organisateur créé avec succès !";
        header('Location: organisateur.php');
        exit();
    }
}


// Function to read all organisateurs
function readOrganisateurs() {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * from organisateur");
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function readerOrganDetails($idOrg){
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM organisateur WHERE id = ?");
    $stmt->execute([$idOrg]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// Function to update an organisateur
function updateOrganisateur($id_organ, $nom, $prenom, $username, $mtpass, $telephone, $admin) {
    global $pdo;

    try {
        $stmt = $pdo->prepare("UPDATE organisateur SET 
                nom = :nom, 
                prenom = :prenom, 
                username = :username, 
                mtpass = :mtpass, 
                telephone = :telephone, 
                creer_par = :creer_par 
                WHERE id = :id");
        
        $stmt->bindParam(':nom', $nom, PDO::PARAM_STR);
        $stmt->bindParam(':prenom', $prenom, PDO::PARAM_STR);
        $stmt->bindParam(':username', $username, PDO::PARAM_STR);
        $stmt->bindParam(':mtpass', $mtpass, PDO::PARAM_STR);
        $stmt->bindParam(':telephone', $telephone, PDO::PARAM_STR);
        $stmt->bindParam(':creer_par', $admin, PDO::PARAM_INT);
        $stmt->bindParam(':id', $id_organ, PDO::PARAM_INT);

        if($stmt->execute()){
            echo "<script>alert('Organisateur modifié avec succès !')</script>";
            echo "<script>window.location.href='organisateur.php'</script>";
        }
    } catch (PDOException $e) {
        // Log the error or handle it appropriately
        error_log("Update Organisateur Error: " . $e->getMessage());
        return false;
    }
}


// Function to delete an organisateur
function deleteOrganisateur($id) {
    global $pdo;
    $stmt = $pdo->prepare("DELETE FROM organisateur WHERE id = ?");
    if($stmt->execute([$id])){
        echo "<script>alert('Organisateur Supprimé avec succès !')</script>";
        echo "<script>window.location.href='organisateur.php'</script>";
        return $stmt;
    }
}



//la fonction pour ajouter la table_evenement 
function creerTable($nom_table, $nbre_place, $creer_par){
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO tables_evenement (nom_table, nbre_place, creer_par) VALUES (?, ?, ?)");
    if($stmt->execute([$nom_table, $nbre_place, $creer_par])){
        echo "<script>alert('Table créée avec succès !')</script>";
        echo "<script>window.location.href='tables.php'</script>";
    }
}

//CONFIRMATION A LA CONNECTION D UN INVITES A UN EVENEMENT
function confirmerInvite($idInvite, $org, $nbre){
    global $pdo;
    $stmt = $pdo->prepare("UPDATE invites SET confirmer = $nbre WHERE invites.id = ? AND creer_par = ?");
    $stmt->execute([$idInvite, $org]);      
}

//compter les nombres des invites confirmés
function compterInvitesConfirmer($creer_par){
    global $pdo;
    $stmt = $pdo->prepare("SELECT SUM(confirmer) as nbre_invite_confirmer FROM invites WHERE confirmer > 0 AND creer_par = ?");
    $stmt->execute([$creer_par]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

//afficher les tables_evenement
function afficherTables($organ){
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM tables_evenement WHERE creer_par = $organ");
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function remplissageTable($creer_par){
    global $pdo;
    $stmt = $pdo->prepare("SELECT SUM(nbre_place) as place_occupe FROM tables_evenement WHERE creer_par = $creer_par");
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
##########################################################
#           LES FONCTIONS POUR DES VERIFICATIONS         #
##########################################################

//Vérifier si la boisson existe
function siBoissonExiste($nomboisson){
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM boisson WHERE nom_boisson = ?");
    $stmt->execute([$nomboisson]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
//Vérifier si la nourriture existe
function siNourritureExiste($nomNourriture){
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM element WHERE nom_element = ?");
    $stmt->execute([$nomNourriture]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

//Vérifier si la  boisson de l'evenement existe
function siBoissonEvenExiste($id_boisson, $organisateur) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM boisson_evenement WHERE id_boisson = ? AND creer_par = ?");
    $stmt->execute([$id_boisson, $organisateur]);
    return $stmt->fetchColumn() > 0;
}
//Vérifier si la  nourriture de l'evenement existe
function siNourritureEvenExiste($id_element, $organisateur) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM element_evenement WHERE id_element = ? AND creer_par = ?");
    $stmt->execute([$id_element, $organisateur]);
    return $stmt->fetchColumn() > 0;
}

//vérifier si l'organisateur existe 
    function siOrganisateurExiste($username, $motpass, $telephone){
        global $pdo;
        $stmt = $pdo->prepare("SELECT * FROM organisateur WHERE username = '$username' OR mtpass = '$motpass' OR telephone = '$telephone'");
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

//vérifier si l'evenement existe
    function siEvenementPlus($idOrgan){
        global $pdo;
        $stmt = $pdo->prepare("SELECT * FROM evenement WHERE creer_par = ?");
        $stmt->execute([$idOrgan]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

//vérifier si le nom de la table existe deja
   
    function siTableExiste($nomtable, $organ){
        global $pdo;
        $stmt = $pdo->prepare("SELECT * FROM tables_evenement WHERE nom_table= ? AND creer_par = ?");
        $stmt->execute([$nomtable, $organ]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

//vérifier si le l'invite existe
    function siInviteExiste($nominvite, $prenominvite, $telephoneinvite){
        global $pdo;
        $stmt = $pdo->prepare("SELECT * FROM invites WHERE nom = ? AND prenom = ? AND telephone = ?");
        $stmt->execute([$nominvite, $prenominvite, $telephoneinvite]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

//LA FONCTION POUR SUPPRIMER LA BOISSON DE L'EVENENEMENT 
    function suprimerBoissonEven($idBoisson){
        global $pdo;
        $stmt = $pdo->prepare("DELETE FROM boisson_evenement WHERE id_boisson = ?");
        if($stmt->execute([$idBoisson])){
            echo "<script>alert('Boisson supprimée avec succès !')</script>";
            echo "<script>window.location.href='boissons.php'</script>";
        }
    }

//LA FONCTION POUR SUPPRIMER L'ELEMENT DE L'EVENENEMENT 
    function suprimerElementEven($idElement){
        global $pdo;
        $stmt = $pdo->prepare("DELETE FROM element_evenement WHERE id = ?");
        if($stmt->execute([$idElement])){
            echo "<script>alert('Element supprimée avec succès !')</script>";
            echo "<script>window.location.href='boissons.php'</script>";
        }
    }

//FONCTION POUR AJOUTER LA BOISSON DE L'EVENEMENT



/*la fonction pour ajouter la boissons dans la base de données
  function ajouterBoisson($nomboisson, $typeboisson, $imageboisson, $creer_par){
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO boisson (nom_boisson, type_boisson, urlimg, creer_par) VALUES (:nomboisson, :typeboisson, :imageboisson, :creer_par)");
    $stmt->bindParam('nom_boisson', $nomboisson);
    $stmt->bindParam('type_boisson', $typeboisson);
    $stmt->bindParam('urlimg', $imageboisson);
    $stmt->bindParam('creer_par', $creer_par);

    if($stmt->execute()){
        echo "<script>alert('Boisson ajoutée avec succès !')</script>";
        echo "<script>window.location.href='boisson.php'</script>";
    }else{
        echo "<script>alert('Erreur lors de l'ajout de la boisson !')</script>";
        echo "<script>window.location.href='boisson.php'</script>";
    }


  }
    */

  //Function to add drink
function ajouterBoisson($nom_boisson, $type_boisson, $image_boisson, $creer_par) {
    global $pdo;
    $query = "INSERT INTO boissons (nom_boisson, type_boisson, image_boisson, creer_par) 
              VALUES (:nom, :type, :image, :createur)";
    $stmt = $pdo->prepare($query);
    if($stmt->execute([
        ':nom' => $nom_boisson,
        ':type' => $type_boisson,
        ':image' => $image_boisson,
        ':createur' => $creer_par
    ])){
        echo "<script>alert('Boisson ajoutée avec succès.');</script>";
        echo "<script>window.location.href='boisson.php'</script>";
    }
}

//AJOUTER INVITES
  function ajouterInvite($nom, $prenom, $appellation, $telephone, $nb_reel, $table, $creer_par){
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO invites (nom, prenom, appellation, telephone, nb_reel, table_invite, creer_par) VALUES (?, ?, ?, ?, ?, ?,?)");
    if($stmt->execute([$nom, $prenom, $appellation, $telephone, $nb_reel, $table, $creer_par])){
        echo "<script>alert('Invité ajouté avec succès !')</script>";
        echo "<script>window.location.href='invites.php'</script>";
    }
}

//la fonction pour recuperer le nombre réel de l'invité
function getNbReelInvite($inviteId) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT nb_reel FROM invites WHERE id = ?");
    $stmt->execute([$inviteId]);
    return $stmt->fetchColumn();
}

//FONCTION POUR SELECTIONNER LES INVITES
function selectionnerInvites($creer_par){
    global $pdo;
    $stmt = $pdo->prepare("SELECT 
    invites.id,
    invites.confirmer,
    invites.nom, 
    invites.prenom, 
    invites.telephone, 
    invites.nb_reel, 
    invites.appellation, 
    tables_evenement.nom_table,
    tables_evenement.id as id_table
    FROM invites 
    INNER JOIN tables_evenement 
    ON invites.table_invite = tables_evenement.id 
    WHERE invites.creer_par = ?
    ORDER BY invites.nom ASC");
    $stmt->execute([$creer_par]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
//la fonction pour recuperer les informations de l'invite à imprimer
function getInviteInfos($inviteId, $organisateurId) {
    global $pdo;
    $sql = "SELECT 
                invites.appellation,
                invites.prenom,
                invites.nom,
                tables_evenement.nom_table
            FROM invites 
            INNER JOIN tables_evenement 
                ON invites.table_invite = tables_evenement.id 
            WHERE invites.creer_par = :organisateur 
              AND invites.id = :inviteId
            ORDER BY invites.nom ASC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':organisateur' => $organisateurId,
        ':inviteId' => $inviteId
    ]);

    return $stmt->fetch(PDO::FETCH_ASSOC);
}


//FONCTION POUR FAIRE LA SOMME DES INVITES D'UNE TABLE
function sommeInvitesTable($idTable, $creer_par){
    global $pdo;
    $stmt = $pdo->prepare("SELECT SUM(nb_reel) AS total_invites FROM invites WHERE table_invite = ? AND creer_par = ?");
    $stmt->execute([$idTable, $creer_par]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

//nombre de place de la table
function nombrePlaceTable($idTable, $creer_par){
    global $pdo;
    $stmt = $pdo->prepare("SELECT nbre_place FROM tables_evenement WHERE id = ? AND creer_par = ?");
    $stmt->execute([$idTable, $creer_par]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

//affichers les evenements
function afficherEvenement(){
    global $pdo;
    $stmt = $pdo->prepare("SELECT code_even, nom_couple, lieu_mariage, date_mariage, type_evenement, nbre_invite FROM evenement ORDER BY date_mariage DESC");
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
    
}

//compter les evenements
function compterEvenement(){
    global $pdo;
    $stmt = $pdo->prepare("SELECT COUNT(*) AS nb_evenement FROM evenement");
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

//compter les evenements en attente
function compterEvenementEnAttente(){
    global $pdo;
    $stmt = $pdo->prepare("SELECT COUNT(*) AS nb_evenement_en_attente FROM evenement WHERE date_mariage > CURDATE()");
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

//compter les evenements succes
function compterEvenementSucces(){
    global $pdo;
    $stmt = $pdo->prepare("SELECT COUNT(*) AS nb_evenement_succes FROM evenement WHERE date_mariage <= CURDATE()");
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

//argent gagné 
function argentGagne(){
    global $pdo;
    $stmt = $pdo->prepare("SELECT SUM(montant) AS total_argent FROM argent");
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

//la fonction pour afficher la somme des invités
function sommeInvites($creer_par){
    global $pdo;
    $stmt = $pdo->prepare("SELECT SUM(nb_reel) AS total_invites FROM invites WHERE creer_par = ?");
    $stmt->execute([$creer_par]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

//Afficher invites d'une table
 function afficherInvitesTable($idTable, $creer_par){
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM invites WHERE table_invite = ? AND creer_par = ?");
    $stmt->execute([$idTable, $creer_par]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

//compter les tables boissons 
function compterTables($creer_par){
    global $pdo;
    $stmt = $pdo->prepare("SELECT COUNT(*) AS nb_tables FROM tables_evenement WHERE creer_par = ?");
    $stmt->execute([$creer_par]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

//Compter les invites de la table
function compterInvitesTable($idTable, $creer_par){
    global $pdo;
    $stmt = $pdo->prepare("SELECT SUM(nb_reel) AS nb_invites FROM invites WHERE table_invite = ? AND creer_par = ?");
    $stmt->execute([$idTable, $creer_par]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

//fonction pour supprimer un invite
function supprimerInvite($idInvite){
    global $pdo;
    $stmt = $pdo->prepare("DELETE FROM invites WHERE id = ?");
    if($stmt->execute([$idInvite])){
        echo "<script>alert('Invite supprimé avec succès !')</script>";
        echo "<script>window.location.href='invites.php'</script>";
    }
}

//Les boissons et le nombre de fois qu'ils ont été choisis
function afficherChoixBoissonsTable($idTable, $creer_par){
    global $pdo;
    $stmt = $pdo->prepare("SELECT b.nom_boisson, COUNT(cbi.id) AS nombre_de_choix
                    FROM choix_boisson_invite cbi
                    JOIN boisson_evenement be ON cbi.id_boisson_event = be.id
                    JOIN boisson b ON be.id_boisson = b.id
                    JOIN invites i ON cbi.id_invite = i.id
                    WHERE i.table_invite = ?
                    AND be.creer_par = ?
                    GROUP BY b.nom_boisson
                    ORDER BY nombre_de_choix DESC, b.nom_boisson");
    $stmt->execute([$idTable, $creer_par]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);

}

function afficherChoixBoissonsTableInvite($idTable, $creer_par, $idInvite){
    global $pdo;
    $stmt = $pdo->prepare("SELECT b.nom_boisson, COUNT(cbi.id) AS nombre_de_choix
    FROM choix_boisson_invite cbi
    JOIN boisson_evenement be ON cbi.id_boisson_event = be.id
    JOIN boisson b ON be.id_boisson = b.id
    JOIN invites i ON cbi.id_invite = i.id
    WHERE i.table_invite = ?
    AND be.creer_par = ?
    AND cbi.id_invite = ?
    GROUP BY b.nom_boisson
    ORDER BY nombre_de_choix DESC, b.nom_boisson");
    $stmt->execute([$idTable, $creer_par, $idInvite]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);

}

//Afficher les boissons choisis par un invite
function afficherBoissonsInviteTable($idInvite, $creer_par){
    global $pdo;
    $stmt = $pdo->prepare("SELECT DISTINCT b.nom_boisson
                FROM choix_boisson_invite cbi
                JOIN boisson_evenement be ON cbi.id_boisson_event = be.id
                JOIN boisson b ON be.id_boisson = b.id
                JOIN invites i ON cbi.id_invite = i.id
                WHERE i.table_invite = ?
                AND be.creer_par = ?
                ORDER BY b.nom_boisson");
    $stmt->execute([$idInvite, $creer_par]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

//Compter le nombre de choix d'une table
function compterChoixTable($idTable, $creer_par){
    global $pdo;
    $stmt = $pdo->prepare("SELECT COUNT(*) AS nb_choix 
    FROM choix_boisson_invite 
    WHERE id_invite IN 
    (SELECT id FROM invites WHERE table_invite = ? AND creer_par = ?)");
    $stmt->execute([$idTable, $creer_par]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

//Compter le nombre de fois qu'une boisson est choisie
function compterBoissonEven($idboisson, $creer_par){
    global $pdo;
    $stmt = $pdo->prepare("SELECT DISTINCT nom_boisson, urlimg, count(id_boisson_event) AS nbre_choix
    FROM choix_boisson_invite cbi JOIN boisson_evenement be ON cbi.id_boisson_event = be.id
    JOIN boisson b ON be.id_boisson = b.id
    WHERE id_boisson_event = ? AND be.creer_par = ?");
    $stmt->execute([$creer_par, $idboisson]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

//Compter le nombre de fois qu'une boisson de l'evenement a ete choisie par les invites
function compterChoixBoisson($idBoisson, $creer_par){
    global $pdo;
    $stmt = $pdo->prepare("SELECT COUNT(*) AS nombre_de_choix
            FROM choix_boisson_invite cbi
            JOIN boisson_evenement be ON cbi.id_boisson_event = be.id
            WHERE be.id = ?
            AND be.creer_par = ? order by nombre_de_choix DESC");
    $stmt->execute([$idBoisson, $creer_par]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
//fonction pour selectionner les etat confirmé des invités
function selectionnerConfirmation(){
    global $pdo;
    $stmt = $pdo->prepare("SELECT confirme");
}


// Function to delete Boisson
function deleteBoisson($id) {
    global $pdo;
    
    // D'abord récupérer le nom du fichier image avant de supprimer l'enregistrement
    $stmt = $pdo->prepare("SELECT urlimg FROM boisson WHERE id = ?");
    $stmt->execute([$id]);
    $boisson = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if($boisson) {
        // Récupérer juste le nom du fichier (au cas où le chemin est stocké)
        $chemin_fichier = $boisson['urlimg'];
        
        // Supprimer l'enregistrement dans la base de données
        $stmt = $pdo->prepare("DELETE FROM boisson WHERE id = ?");
        if($stmt->execute([$id])){
            // Supprimer le fichier physique s'il existe
            if(file_exists($chemin_fichier)) {
                unlink($chemin_fichier);
                echo "<script>alert('Boisson et son image supprimées avec succès !')</script>";
            } else {
                echo "<script>alert('Boisson supprimée avec succès ! (Image non trouvée dans le dossier)')</script>";
            }
            echo "<script>window.location.href='add_drink.php'</script>";
            return true;
        }
    } else {
        echo "<script>alert('Boisson non trouvée !')</script>";
        echo "<script>window.location.href='add_drink.php'</script>";
        return false;
    }
}


//LA FONCTION POUR SELECTION LES BOISSONS EVENEMENT
function selectionnerBoissonsEvenement($id_boissons, $creer_par){
try {
     global $pdo;
    // Vérifier si des préférences ont été soumises
    if(isset($_POST['preferences']) && is_array($_POST['preferences'])) {
        // Préparer la requête d'insertion
        $stmt = $pdo->prepare("INSERT INTO preferences (option_value) VALUES (:option)");

        // Insérer chaque option cochée
        foreach($_POST['preferences'] as $option) {
            $stmt->execute(['option' => $option]);
        }

        echo "Préférences enregistrées avec succès !";
    }
} catch(PDOException $e) {
    echo "Erreur : " . $e->getMessage();
}
}

   //LA FONCTION CREER EVENEMENT
   function creerEvenement($prenomM, $prenomF, $nomCouple, $dateMariage, $lieuMariage, $heureDebut, $typeEven, $nbreInvite, $creer_par, $codeEven) {
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO evenement (prenom_mari, prenom_femme, nom_couple, date_mariage, lieu_mariage, heure_debut, type_evenement, nbre_invite, creer_par, code_even) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    if($stmt->execute([$prenomM, $prenomF, $nomCouple, $dateMariage, $lieuMariage, $heureDebut, $typeEven, $nbreInvite, $creer_par, $codeEven])){
        echo "<script>alert('Evenement créé avec succès !')</script>";
        echo "<script>window.location.href='evenement.php'</script>";
    }
    else{
        echo "<script>alert('Erreur lors de la création de l'événement !')</script>";
        echo "<script>window.location.href='evenement.php'</script>";
    }
}


    function genererCodeEvenement($prenomM, $prenomF, $nomCouple, $dateMariage, $lieuMariage, $heureDebut, $typeEven, $nbreInvite, $creer_par) {
        $code = $prenomM . $prenomF . $nomCouple . $dateMariage . $lieuMariage . $heureDebut . $typeEven . $nbreInvite . $creer_par . $codeEven;
        $code = strtoupper(substr(md5($code), 0, 10));
        return $code;
        
    }
   
    // FONCTION POUR LIRE L'EVENEMENT
    function readEvenement($idOrg) {
        global $pdo;
        $stmt = $pdo->prepare("SELECT * FROM evenement WHERE creer_par = '$idOrg'");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
     
    //FONCTION POUR RECUPERE LE NOMBRE D'INVITES 
    function nombreInvites($idOrg){
        global $pdo;
        $stmt = $pdo->prepare("SELECT nbre_invite FROM evenement WHERE creer_par = '$idOrg'");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    //la fonction pour supprimer l'evenement 
    function deleteEvenement($ideven){
        global $pdo;
        $stmt = $pdo->prepare("DELETE FROM evenement WHERE id = '$ideven'");
        if($stmt->execute()){
            echo "<script>alert('Evenement Supprimé avec succès !')</script>";
            echo "<script>window.location.href='evenement.php'</script>";
        }
    }

    //la fonction pour vérifier si le médias existe deja

    function siMediasExiste($nommedias){
        global $pdo;
        $stmt = $pdo->prepare("SELECT * FROM medias WHERE url_media = ? ");
        $stmt->execute([$nommedias]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    //la fonction qui permet d'afficher les medias de type photo 
    function afficherMediasPhoto($organisateur){
        global $pdo;
        $stmt = $pdo->prepare("SELECT * FROM medias WHERE type_media='photo' AND creer_par= ?");
        $stmt->execute([$organisateur]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    //la fonction pour afficher la vidéo de l'evenement 
    function afficherVideoEvenement($organisateur){
        global $pdo;
        $stmt = $pdo->prepare("SELECT * FROM medias WHERE type_media='video' AND creer_par= ?");
        $stmt->execute([$organisateur]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    //la fonction pour supprimer le media
  
    function supprimerMedia($idmedia) {
        global $pdo;
        
        // D'abord récupérer le nom du fichier avant de supprimer l'enregistrement
        $stmt = $pdo->prepare("SELECT url_media FROM medias WHERE id = ? AND type_media = 'photo'");
        $stmt->execute([$idmedia]);
        $media = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if($media) {
            // Récupérer juste le nom du fichier (au cas où le chemin est stocké)
            $chemin_fichier = $media['url_media'];
            
            // Supprimer l'enregistrement dans la base de données
            $stmt = $pdo->prepare("DELETE FROM medias WHERE id = ? AND type_media = 'photo'");
            if($stmt->execute([$idmedia])) {
                // Supprimer le fichier physique s'il existe
                if(file_exists($chemin_fichier)) {
                    if(unlink($chemin_fichier)) {
                        echo "<script>alert('Media supprimé avec succès de la base de données et du dossier !'); window.location.href='medias.php';</script>";
                    } else {
                        echo "<script>alert('Media supprimé de la base de données mais problème lors de la suppression du fichier !'); window.location.href='medias.php';</script>";
                    }
                } else {
                    echo "<script>alert('Media supprimé de la base de données. Le fichier n\\'a pas été trouvé dans le dossier.'); window.location.href='medias.php';</script>";
                }
            }
        } else {
            echo "<script>alert('Media non trouvé !'); window.location.href='medias.php';</script>";
        }
    }

    //supprimer la video et l'enlever même du dossier medias
    function supprimerVideo($idmedia){
        global $pdo;
        
        // D'abord, récupérer le nom du fichier vidéo avant de supprimer l'enregistrement
        $stmt = $pdo->prepare("SELECT url_media FROM medias WHERE id = ? AND type_media = 'video'");
        $stmt->execute([$idmedia]);
        $video = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if($video) {
            $chemin_fichier = $video['url_media']; // Ajustez le chemin selon votre structure
            $nom_fichier = basename($chemin_fichier, ".mp4");

            // Supprimer l'enregistrement dans la base de données
            $stmt = $pdo->prepare("DELETE FROM medias WHERE id = ? AND type_media = 'video'");
            if($stmt->execute([$idmedia])){
                // Supprimer le fichier physique s'il existe
                if(file_exists($chemin_fichier)) {
                    if(unlink($chemin_fichier)) {
                        echo "<script>alert('Vidéo supprimée avec succès de la base de données et du dossier medias!'); window.location.href='medias.php';</script>";
                    } else {
                        echo "<script>alert('Vidéo supprimée de la base de données mais problème lors de la suppression du fichier!'); window.location.href='medias.php';</script>";
                    }
                } else {
                    echo "<script>alert('Vidéo supprimée de la base de données. Le fichier n\'a pas été trouvé dans le dossier medias.'); window.location.href='medias.php';</script>";
                }
            }
        } else {
            echo "<script>alert('Vidéo non trouvée!'); window.location.href='medias.php';</script>";
        }
    }

    #########################################################################################
    # LES FONCTIONS POUR LA PAGE INVITATIONS                                                #
    #########################################################################################
    /*
    la fonction qui permet un invite de l'evenement de se connecter avec son 
    numéro de téléphone
    */
    function login_invitation($numero){
        global $pdo;
        $stmt = $pdo->prepare("SELECT * FROM invites WHERE telephone = ?");
        $stmt->execute([$numero]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    //fonction pour selection le prenom du mari et de la femme dans la table evenement 
    function afficherMaries($organisateur){
        global $pdo;
        $stmt = $pdo->prepare("SELECT prenom_mari as mari, prenom_femme as femme FROM evenement WHERE creer_par = ?");
        $stmt->execute([$organisateur]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    //la fonction pour compter le nombre de choix boisson d'un invité
    function compterChoix($idinvite){
        global $pdo;
        $stmt = $pdo->prepare("SELECT COUNT(*) as nb_choix FROM choix_boisson_invite WHERE id_invite = ?");
        $stmt->execute([$idinvite]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    //la fonction pour recuperer le nombre réel d'invités
    function recupererNbInvites($idinvite){
        global $pdo;
        $stmt = $pdo->prepare("SELECT nb_reel FROM invites WHERE id = ?");
        $stmt->execute([$idinvite]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    //la fonction pour compter le nombre de choix des invités
    function compterChoixBoissonEvenement($creer_par){
        global $pdo;
        $stmt = $pdo->prepare("SELECT count(*) as nbre_choix FROM choix_boisson_invite
        JOIN invites ON choix_boisson_invite.id_invite = invites.id
        WHERE creer_par = ?");
        $stmt->execute([$creer_par]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    //recuperer chaque boisson et le nombre de choix
    function boissonEtNombreDeChoix($creer_par){
    global $pdo;
    $stmt = $pdo->prepare("SELECT b.nom_boisson, b.prix_init,
        COUNT(cbi.id_boisson_event) AS nb_choix, be.id
        FROM boisson b
        INNER JOIN boisson_evenement be ON b.id = be.id_boisson
        LEFT JOIN choix_boisson_invite cbi ON be.id = cbi.id_boisson_event
        WHERE be.creer_par = ?
        GROUP BY b.nom_boisson, b.prix_init, be.id
        HAVING COUNT(cbi.id_boisson_event) > 0");
    $stmt->execute([$creer_par]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


    //recuper le prix unitaire de la boisson
    function recupererPrixUnitaire($id_boisson){
        global $pdo;
        $stmt = $pdo->prepare("SELECT prix_init FROM boisson WHERE id = ?");
        $stmt->execute([$id_boisson]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    //selectionner le code evenement 
    function recupererCodeEvent($org){
        global $pdo;
        $stmt = $pdo->prepare("SELECT code_even FROM evenement WHERE creer_par = ?");
        $stmt->execute([$org]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
   //la fonction pour enregistre le choix de la boison d'un invités
   function enregistrerChoix($idboisson, $idinvite){
        global $pdo;
        $stmt = $pdo->prepare("INSERT INTO choix_boisson_invite (id_boisson_event, id_invite) VALUES (?, ?)");
        $stmt->execute([$idboisson, $idinvite]);
    }

    //la fonction pour recuperer le code evenement à partir du numéro de telephone
    function recupererCodeEventParNumero($numero){
        global $pdo;
        $stmt = $pdo->prepare("select code_even from invites 
                                JOIN organisateur on invites.creer_par = organisateur.id
                                JOIN evenement on organisateur.id = evenement.creer_par
                                WHERE invites.telephone= ?");
        $stmt->execute([$numero]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
 
    //inserer l'invité dans la table presence
    function pointerPresence($id_invite, $id_organ, $nb_reel){
        global $pdo;
        $stmt = $pdo->prepare("INSERT INTO presence_invites_evenement (id_organ, id_invite, nbre_reel) VALUES (?, ?, ?)");
        $stmt->execute([$id_organ, $id_invite, $nb_reel]);
    }

    //recupere l'id de l'organisateur
    function recupererIdOrganisateur($organisateur){
        global $pdo;
        $stmt = $pdo->prepare("SELECT DISTINCT invites.creer_par, evenement.nbre_invite
                                FROM invites
                                JOIN organisateur
                                ON invites.creer_par = organisateur.id
                                JOIN evenement
                                ON organisateur.id = evenement.creer_par
                                WHERE organisateur.id= ?"); 
        $stmt->execute([$organisateur]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
     //recupere l'id de l'organisateur
    function recupererIdOrganisateur1($invite){
        global $pdo;
        $stmt = $pdo->prepare("SELECT DISTINCT invites.creer_par, evenement.nbre_invite
                                FROM invites
                                JOIN organisateur
                                ON invites.creer_par = organisateur.id
                                JOIN evenement
                                ON organisateur.id = evenement.creer_par
                                WHERE invites.id= ?"); 
        $stmt->execute([$invite]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    //compte le nombre des presences
    function compterPresence($organisateur){
        global $pdo;
        $stmt = $pdo->prepare("SELECT SUM(nbre_reel) as nb_presence FROM presence_Invites_Evenement WHERE id_organ = ?");
        $stmt->execute([$organisateur]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    //verifier si les clés id_org et id_invite
    function estPresent($id_org, $id_invite){
        global $pdo;
        $stmt = $pdo->prepare("SELECT * FROM presence_Invites_Evenement WHERE id_organ = ? AND id_invite = ?");
        $stmt->execute([$id_org, $id_invite]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    //recuperer les informations de la céremonie
    function recupererInfoCeremonie($id_org){
        global $pdo;
        $stmt = $pdo->prepare("SELECT * FROM evenement WHERE creer_par = ?");
        $stmt->execute([$id_org]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    //afficher catégorie
    function afficherCategorie(){
        global $pdo;
        $stmt = $pdo->prepare("SELECT * FROM categorie");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
?>

