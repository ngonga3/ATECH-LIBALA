<?php
session_start();
include_once 'TRAITEMENTS/fonctions.php'; 
$organisateur = $_SESSION['user_id'];

$popup = '';
if (isset($_POST['valider'])) {
  $data = $_POST['qrData'];
  $numerique = (int) preg_replace('/\D/', '', $data);
  $dataOrg = recupererIdOrganisateur1($numerique);
  if (!$dataOrg) {
    $popup = 'evenement'; // QR inconnu
  } else {
    $organ = $dataOrg['creer_par'];
    if ($organisateur != $organ) {
      $popup = 'evenement';
    } else {
      if (estPresent($organisateur, $numerique)) {
        $popup = 'deja';
      } else {
        $nbre_reel = getNbReelInvite($numerique);
        pointerPresence($numerique, $organisateur, $nbre_reel);
        $popup = 'succes';
      }
    }
  }
}

$dataOrg = recupererIdOrganisateur($organisateur);
$total_invites = sommeInvites($organisateur);
$total_invites = htmlspecialchars($total_invites['total_invites'] ?? 0);  
$totalInvites = $total_invites;
$dataPresence = compterPresence($organisateur);
$nbrePresent = $dataPresence['nb_presence'] ?? 0;
$pourcent = ($totalInvites > 0) ? round($nbrePresent * 100 / $totalInvites, 2) : 0;
$nbRestants = $totalInvites - $nbrePresent;
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Libala Tech</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
  <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
  <style>
    body, html { height: 100%; margin: 0; background: linear-gradient(to bottom right,rgb(255, 255, 255), #fff2eb); }
    .container-box {
      background-image: url('images/couple2.png'); border: 5px solid gold;
      border-radius: 20px; padding: 20px; max-width: 800px; margin: auto;
      background: white; height: 100vh; display: flex;
      flex-direction: column; justify-content: space-between;
    }
    .scanner {
      position: relative; width: 100%; max-width: 250px; aspect-ratio: 1 / 1;
      margin: auto; border-radius: 20px; overflow: hidden;
      box-shadow: 0 0 15px rgba(255, 215, 0, 0.6); background: #000;
    }
    #qrData{
      text-align: center;
      font-size : 2em;
    }
    #qr-scanner > video {
      position: absolute !important; top: 0; left: 0;
      width: 100% !important; height: 100% !important; object-fit: cover !important;
    }
    .logo { width: 80px; margin-bottom: 10px; }
    .modal .modal-content { border-radius: 15px; }
  </style>
</head>
<body>

<div class="container-box">
  <div>
    <div class="d-flex flex-nowrap gap-2 justify-content-center overflow-auto mb-3 px-1">
      <div class="card text-center shadow-sm border-success flex-shrink-0" style="width: 120px;">
        <div class="card-body p-2">
          <i class="material-icons text-success">person</i>
          <div id="percent-count" class="fw-bold text-success small mt-1">0%</div>
          <small>Taux</small>
        </div>
      </div>
      <div class="card text-center shadow-sm border-primary flex-shrink-0" style="width: 120px;">
        <div class="card-body p-2">
          <i class="material-icons text-primary">event_available</i>
          <div id="present-count" class="fw-bold text-primary small mt-1">0</div>
          <small>Présents</small>
        </div>
      </div>
      <div class="card text-center shadow-sm border-danger flex-shrink-0" style="width: 120px;">
        <div class="card-body p-2">
          <i class="material-icons text-danger">group</i>
          <div id="reste-count" class="fw-bold text-danger small mt-1">0</div>
          <small>Restants</small>
        </div>
      </div>
    </div>

    <div class="text-center mb-3">
      <a href="evenement.php"><img src="images/logo.png" class="logo" alt="Logo Libala Tech"></a>
    </div>

    <div class="d-flex justify-content-center mb-3">
      <div id="qr-scanner" class="scanner"></div>
    </div>
  </div>

  <div class="text-center mb-3">
    <button id="stopScan" class="btn btn-danger">Arrêter Scan</button>
  </div>
</div>

<!-- QR Form Modal -->
<div class="modal fade" id="qrModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content p-4">
      <h5 class="modal-title text-center">INVITÉ(E)</h5>
      <form id="qrForm" action="authen.php" method="POST">
        <div class="mb-3">
          <label for="qrData" class="form-label">Données</label>
          <textarea class="form-control" id="qrData" rows="5" name="qrData" readonly></textarea>
        </div>
        <button type="submit" class="btn btn-success w-100" name="valider">Envoyer</button>
      </form>
    </div>
  </div>
</div>

<!-- MODALES -->
<div class="modal fade" id="modalErreurEvenement" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content text-center p-4 bg-danger-subtle">
      <h5 class="modal-title text-danger">Erreur</h5>
      <p>Ce QR code n'appartient pas à votre événement.</p>
    </div>
  </div>
</div>

<div class="modal fade" id="modalDejaAuth" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content text-center p-4 bg-warning-subtle">
      <h5 class="modal-title text-warning">Déjà validé</h5>
      <p>Cette personne a déjà été enregistrée.</p>
    </div>
  </div>
</div>

<div class="modal fade" id="modalSucces" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content text-center p-4 bg-success-subtle">
      <h5 class="modal-title text-success">Succès</h5>
      <p>Présence validée avec succès !</p>
    </div>
  </div>
</div>

<!-- COUNTERS -->
<script>
  function animateCount(id, endValue, suffix = "", duration = 1000) {
    const el = document.getElementById(id);
    let start = 0;
    const increment = endValue / (duration / 20);
    const counter = setInterval(() => {
      start += increment;
      if (start >= endValue) {
        start = endValue;
        clearInterval(counter);
      }
      el.textContent = Math.floor(start) + suffix;
    }, 20);
  }

  window.addEventListener("load", () => {
    animateCount("percent-count", <?= $pourcent ?>, "%");
    animateCount("present-count", <?= $nbrePresent ?>);
    animateCount("reste-count", <?= $nbRestants ?>);

    // Gestion des modales conditionnelles
    const popup = "<?= $popup ?>";
    if (popup === "evenement") {
      new bootstrap.Modal(document.getElementById("modalErreurEvenement")).show();
    } else if (popup === "deja") {
      new bootstrap.Modal(document.getElementById("modalDejaAuth")).show();
    } else if (popup === "succes") {
      new bootstrap.Modal(document.getElementById("modalSucces")).show();
    }
  });
</script>

<!-- SCAN QR -->
<script>
  let html5QrCode = new Html5Qrcode("qr-scanner");
  let isScanning = false;

  function startCamera() {
    if (isScanning) return;
    html5QrCode.start(
      { facingMode: "environment" },
      { fps: 10 },
      qrCodeMessage => {
        document.getElementById("qrData").value = qrCodeMessage;
        new bootstrap.Modal(document.getElementById("qrModal")).show();
        html5QrCode.stop().then(() => {
          html5QrCode.clear();
          isScanning = false;
        });
      },
      error => {}
    ).then(() => {
      isScanning = true;
    }).catch(err => {
      alert("Erreur caméra : " + err);
    });
  }

  document.getElementById("stopScan").addEventListener("click", () => {
    if (html5QrCode && isScanning) {
      html5QrCode.stop().then(() => {
        html5QrCode.clear();
        isScanning = false;
      });
    }
  });

  window.addEventListener("load", startCamera);
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
