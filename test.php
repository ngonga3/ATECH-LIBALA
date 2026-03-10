<?php
  session_start();
  $organisateur = $_SESSION['user_id'];
  $nom_org = $_SESSION['prenom'];
  include_once 'TRAITEMENTS/fonctions.php'; 
// Liste des invités
// Récupérer les invités liés à l’événement
                                  $stmt = $pdo->prepare("SELECT invites.id, invites.appellation, invites.nom, invites.prenom, tables_evenement.nom_table
                                  FROM invites INNER JOIN tables_evenement ON invites.table_invite = tables_evenement.id
                                  WHERE invites.creer_par = ?");
                                  $stmt->execute([$organisateur]);
                                  $invites = $stmt->fetchAll(PDO::FETCH_ASSOC);
/*$invites = [
    ['id' => 'invite_001', 'name' => 'Jean Dupont'],
    ['id' => 'invite_002', 'name' => 'Marie Curie'],
    ['id' => 'invite_003', 'name' => 'Albert Einstein'],
];*/
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Invitations Mariage</title>
  <style>
       body {
        font-family: 'Cormorant Garamond', serif;
        background-color: #f8f8f8;
        color: #333;
    }

    .invitation-card {
        max-width: 800px;
        margin: 50px auto;
        background-color: #fff;
        border-radius: 5px;
        overflow: hidden;
        position: relative;
        box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
    }

    #florial-right {
        margin-left: -15px;
    }

    .border-frame {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        border: 1px solid #ccc;
        margin: 20px;
        pointer-events: none;
        z-index: 10;
    }

    .corner-decoration {
        position: absolute;
        width: 40px;
        height: 40px;
        background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 40 40"><path d="M1,1 C20,1 39,20 39,39" fill="none" stroke="%23aaa" stroke-width="1"/><path d="M1,5 C20,5 35,20 35,39" fill="none" stroke="%23aaa" stroke-width="1"/></svg>');
        background-size: contain;
    }

    .top-left { top: 15px; left: 15px; }
    .top-right { top: 15px; right: 15px; transform: rotate(90deg); }
    .bottom-left { bottom: 15px; left: 15px; transform: rotate(-90deg); }
    .bottom-right { bottom: 15px; right: 15px; transform: rotate(180deg); }

    .card-content {
        display: flex;
        padding: 30px;
    }

    .image-container {
        flex: 1;
        position: relative;
        min-height: 300px;
        margin-bottom: 100px;
    }

    .couple-image {
        width: 90%;
        height: auto;
        border-radius: 80%;
        position: relative;
        z-index: 1;
    }

    .floral-overlay {
        position: absolute;
        z-index: 2;
    }

    .floral-top-left {
        top: -15px;
        left: -15px;
        width: 80px;
        height: 80px;
    }

    .floral-bottom-right {
        bottom: -25px;
        right: -15px;
        width: 120px;
        height: 120px;
    }

    .floral-image {
        width: 100%;
        height: 100%;
        object-fit: contain;
        border-radius: 60px;
    }

    .text-container {
        flex: 1;
        padding: 20px 30px;
        text-align: center;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .save-date {
        text-transform: uppercase;
        letter-spacing: 2px;
        font-size: 14px;
        margin-bottom: -35px;
        color: #555;
    }

    .couple-names {
        font-family: 'Dancing Script', cursive;
        font-size: 48px;
        margin-bottom: 20px;
        line-height: 1.1;
    }

    .couple-names .ampersand {
        color: #b23a5c;
        font-size: 42px;
    }

    .invite-text {
        text-transform: uppercase;
        letter-spacing: 1px;
        font-size: 14px;
        line-height: 1.5;
        margin-bottom: 30px;
        color: #555;
    }

    .date-time {
        font-size: 18px;
        margin-bottom: 30px;
        border-top: 1px solid #b23a5c;
        border-bottom: 1px solid #b23a5c;
        padding: 10px 0;
    }

    .church-icon {
        margin-bottom: 15px;
        color: #b23a5c;
    }

    .venue-name {
        font-weight: 600;
        margin-bottom: 5px;
    }

    .venue-address {
        font-size: 16px;
        line-height: 1.4;
    }

    .qr-code-under-photo {
        display: flex;
        flex-direction: column;
        align-items: center;
        position: absolute;
        bottom: -120px;
        left: 50%;
        transform: translateX(-50%);
        width: 100%;
        text-align: center;
        background-color: rgba(255, 255, 255, 0.9);
        padding: 10px;
        border-radius: 5px;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    }

    .qr-code-image {
        border: 1px solid #eee;
        padding: 5px;
        background-color: white;
        width: 100px;
        height: 100px;
    }

    @media (max-width: 767px) {
        .card-content {
            flex-direction: column;
        }
        .couple-names {
            font-size: 36px;
        }
        .date-time {
            font-size: 16px;
        }
    }

    @media print {
        @page {
            size: A4 landscape;
            margin: 0;
        }

        body {
            margin: 0;
            padding: 0;
            background: white;
        }

        .container {
            margin: 0;
            page-break-after: always;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        button {
            display: none;
        }
    }
  </style>

</head>
<body>

<button onclick="window.print()">Imprimer toutes les invitations</button>

<div class="printable">
<?php foreach ($invites as $invite): ?>
    <div class="container">
        <div class="invitation-card">
            <div class="border-frame"></div>
            <div class="corner-decoration top-left"></div>
            <div class="corner-decoration top-right"></div>
            <div class="corner-decoration bottom-left"></div>
            <div class="corner-decoration bottom-right"></div>

            <div class="card-content">
                <div class="image-container">
                    <img src="images/OR2.jpg" alt="Catrise and Will" class="couple-image" style="height: 330px;">

                    <div class="floral-overlay floral-top-left">
                        <img src="images/f1.jpg" alt="White Rose Decoration" class="floral-image">
                    </div>

                    <div class="floral-overlay floral-bottom-right">
                        <img src="images/f1.jpg" alt="" class="floral-image" id="florial-right">
                    </div>

                    <div class="qr-code-under-photo">
                        <img src="images/qr.png" alt="QR Code" class="qr-code-image">
                    </div>
                </div>

                <div class="text-container">
                    <div class="save-date">
                        <img src="images/logo.png" alt="" style="width:100px; height: 100px;">
                    </div>
                    <h1 class="couple-names">Orvie <span class="ampersand">&</span>Tressy</h1>
                    <div class="invite-text">Vous invite à celebrer<br>leur marriage</div>

                    <div class="date-time">
                        Saturday, May 15 | 5PM
                    </div>

                    <div class="church-icon">
                        <svg width="30" height="30" viewBox="0 0 512 512">
                            <path fill="#b23a5c" d="M256 0L0 160v32h512v-32L256 0zM112 192v320h288V192H112z M288 384c0 17.7-14.3 32-32 32s-32-14.3-32-32V288c0-17.7 14.3-32 32-32s32 14.3 32 32v96z"/>
                        </svg>
                    </div>

                    <div class="venue-name">NEW VALLEY CHURCH</div>
                    <div class="venue-address">
                        101 E Comstock Dr, Chandler,<br>
                        AZ 85225
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php endforeach; ?>
</div>

</body>
</html>
