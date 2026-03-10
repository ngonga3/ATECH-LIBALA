<?php
session_start();
include 'TRAITEMENTS/fonctions.php';

?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Choix de l'Événement</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet"/>
  <style>
    body {
      background: #f5f5f5;
      font-family: 'Segoe UI', sans-serif;
    }

    .card-container {
      max-width: 400px;
      margin: 50px auto;
      padding: 2rem;
      background: white;
      border-radius: 20px;
      box-shadow: 0 10px 20px rgba(0,0,0,0.1);
      animation: fadeInDown 1s ease-in-out;
    }

    .logo {
      display: block;
      margin: 0 auto 20px;
      width: 150px;
    }

    .title {
      text-align: center;
      font-weight: bold;
      margin-bottom: 1.5rem;
      color: #333;
    }

    .event-btn {
      display: flex;
      align-items: center;
      justify-content: start;
      padding: 0.75rem 1.25rem;
      border: 2px solid #ffc107;
      border-radius: 12px;
      margin-bottom: 1rem;
      background-color: #fff;
      font-weight: bold;
      font-size: 1.1rem;
      transition: transform 0.3s ease;
    }

    .event-btn:hover {
      transform: scale(1.03);
      background-color: #fffbe6;
    }
    a{
        text-decoration: none;
    }

    .status-dot {
      width: 20px;
      height: 20px;
      border-radius: 50%;
      margin-right: 15px;
      border: 2px solid #00000020;
      animation: pulse 1.5s infinite;
    }

    .status-green {
      background: #00d084;
      border-color: #00d084;
    }

    .status-yellow {
      background: #ffcc00;
      border-color: #ffcc00;
    }

    .status-red {
      background: #d32f2f;
      border-color: #d32f2f;
    }

    @keyframes pulse {
      0% { transform: scale(1); opacity: 1; }
      50% { transform: scale(1.2); opacity: 0.6; }
      100% { transform: scale(1); opacity: 1; }
    }

    @keyframes fadeInDown {
      from { opacity: 0; transform: translateY(-30px); }
      to { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>
<body>

  <div class="card-container shadow animate__animated animate__fadeIn">
    <img src="images/logo.png" alt="ATECH Logo" class="logo">
    
    <div class="title">Sélectionnez votre Événement</div>
    <?php
    // Afficher les événements associés à l'invité
    $invites = $_SESSION['invites_multi'];
      
    foreach ($invites as $invite) {
        // On passe l'id de l'événement ou de l'organisateur dans l'URL
            $_SESSION['organ'] = $invite['creer_par'];
            $_SESSION['invite_id'] = $invite['id'];
            $_SESSION['invite_nom'] = $invite['nom'];
            $_SESSION['invite_prenom'] = $invite['prenom'];
            $_SESSION['invite_telephone'] = $invite['telephone'];
            $_SESSION['nbre_reel'] = $invite['nb_reel'];
            $_SESSION['appellation'] = $invite['appellation'];
            $_SESSION['code_evenement'] = $invite['code_even'];
        $id_invite = urlencode($invite['id']);
        $id_organisateur = urlencode($invite['creer_par']); // ou 'id_organisateur' si tu préfères
        confirmerInvite($invite['id'], $invite['creer_par'], $invite['nb_reel']);
        echo "<a href='invitation1.php?id_organisateur=$id_organisateur &id_invite=$id_invite'>";
        echo "<button class='event-btn w-100'>";
        echo "<span class='status-dot status-green'></span>";
        echo htmlspecialchars($invite['prenom_mari']) . " et " . htmlspecialchars($invite['prenom_femme']);
        echo "</button>";
        echo "</a>";
    }
 
    ?>


    <!-- Event 1 -->
     

    <!-- Event 2 -->
     

    <!-- Event 3 
     <a href="">
    <button class="event-btn w-100">
      <span class="status-dot status-red"></span>
      Gad & Bénédicte
    </button>
    </a>
    -->
  </div>

</body>
</html>
