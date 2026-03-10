<?php
  session_start();
  $organisateur = $_SESSION['user_id'];
  $nom_org = $_SESSION['prenom'];
  include_once 'TRAITEMENTS/fonctions.php'; 

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $nom_boisson = isset($_POST['boisson']) ? trim($_POST['boisson']) : null;
        $prix_actuel = isset($_POST['prix_actuel']) ? (int) $_POST['prix_actuel'] : null;

        if ($nom_boisson && $prix_actuel > 0) {
            try {
                $stmt = $pdo->prepare("UPDATE boisson SET prix_init = :prix WHERE nom_boisson = :nom");
                $stmt->execute([
                    ':prix' => $prix_actuel,
                    ':nom' => $nom_boisson
                ]);
                // Redirection avec ancre
                header("Location: pricing_drink.php?success=1&focus=" . urlencode($nom_boisson));
                exit();
            } catch (PDOException $e) {
                echo "Erreur lors de la mise à jour du prix : " . $e->getMessage();
            }
        } else {
            echo "Erreur : Données manquantes ou invalides.";
        }
    }

?>

<!DOCTYPE html>
<html lang="fr">
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="css/bootstrap.min.css" />
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css"
    />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/dataTables.bootstrap5.min.css" />
    <link rel="stylesheet" href="css/style.css" />
    <title>Atech Libala | Pricing_drink</title>
   <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f8f9fa;
      margin: 0;
      padding-top: 2px; /* pour le navbar fixe */
    }

    .navbar {
      background-color: #000;
    }

    .header {
      font-family: 'Cormorant Garamond', serif;
      font-size: 1.3rem;
      font-weight: bold;
      color: #d4af37; /* doré */
      margin-bottom: -5px;
    }

    .container-scroll {
      max-height: 450px;
      overflow-y: auto;
      overflow-x: hidden;
      padding: 5px;
      background-color: #fff;
      border-radius: 12px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }

    .boisson-img {
      height: 40px;
      width: auto;
    }

    .boisson-nom {
      font-weight: 600;
      font-size: 1.1rem;
      text-transform: capitalize;
      margin-top: 5px;
    }

    .prix-unitaire {
      font-weight: bold;
      font-size: 1.3rem;
      color: #333;
    }

    .form-inline {
      display: flex;
      gap: 10px;
      justify-content: center;
      align-items: center;
    }

    .input-prix {
      width: 120px;
      padding: 5px;
    }

    .btn-update {
      background-color: #198754;
      color: #fff;
      font-weight: 500;
      padding: 6px 12px;
      border-radius: 6px;
      border: none;
      transition: background-color 0.3s ease;
    }

    .btn-update:hover {
      background-color: #157347;
    }

    .boisson-row {
      border-bottom: 1px solid #dee2e6;
      padding: 15px 0;
    }

    .boisson-row:last-child {
      border-bottom: none;
    }
  </style>
  </head>
  <body>
    <!-- top navigation bar -->
     <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
      <div class="container-fluid">
        <button
          class="navbar-toggler"
          type="button"
          data-bs-toggle="offcanvas"
          data-bs-target="#sidebar"
          aria-controls="offcanvasExample"
        >
          <span class="navbar-toggler-icon" data-bs-target="#sidebar"></span>
        </button>
        <a
          class="navbar-brand me-auto ms-lg-0 ms-3 text-uppercase fw-bold"
          href="index.html"
          >Atech Libala 
        </a><br>
        <button
          class="navbar-toggler"
          type="button"
          data-bs-toggle="collapse"
          data-bs-target="#topNavBar"
          aria-controls="topNavBar"
          aria-expanded="false"
          aria-label="Toggle navigation"
        >
          <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="topNavBar">
          <form class="d-flex ms-auto my-3 my-lg-0">
            <div class="input-group">
              <input
                class="form-control bg-white"
                type="search"
                placeholder="Search"
                aria-label="Search"
                id="searchInput"
              />
              <button class="btn btn-primary" type="submit">
                <i class="bi bi-search"></i>
              </button>
            </div>
          </form>
          <ul class="navbar-nav">
            <li class="nav-item dropdown">
              <a
                class="nav-link dropdown-toggle ms-2"
                href="#"
                role="button"
                data-bs-toggle="dropdown"
                aria-expanded="false"
              >
                <i class="bi bi-person-fill"></i>
              </a>
              <ul class="dropdown-menu dropdown-menu-end">
                  <li class="dropdown-item d-flex align-items-center gap-2">
                    <span class="rounded-circle bg-success d-inline-block" style="width:10px; height:10px;"></span>
                    <strong><?= htmlspecialchars($nom_org) ?></strong>
                  </li>
                  <li><hr class="dropdown-divider"></li>
                  <li><a class="dropdown-item text-danger" href="logout.php"><i class="bi bi-box-arrow-right me-1"></i> Déconnexion</a></li>
             </ul>

              </ul>
            </li>
          </ul>
        </div>
      </div>
    </nav>
    <!-- top navigation bar -->
    <!-- offcanvas -->
    <div
      class="offcanvas offcanvas-start sidebar-nav bg-dark"
      tabindex="-1"
      id="sidebar"
    >
      <div class="offcanvas-body p-0">
      <nav class="navbar-dark">
        <ul class="navbar-nav">

          <?php if ($_SESSION['role'] !== 'organisateur') : ?>
            <?php 
              echo'
              <li>
              <div class="text-muted small fw-bold text-uppercase px-3 mb-3">
                ESPACE ADMINISTRATEUR
              </div>
            </li>
              <li>
              <a href="atech_libala.php" class="nav-link px-3">
                <span class="me-2"><i class="bi bi-layout-split"></i></span>
                <span>Events</span>
              </a>
            </li>

            <li>
              <a href="add_drink.php" class="nav-link px-3">
                <span class="me-2"><i class="bi bi-cup"></i></span>
                <span>Base Boissons</span>
              </a>
            </li>
            <li>
              <a href="pricing_drink.php" class="nav-link px-3 active">
                <span class="me-2"><i class="bi bi-cash"></i></span>
                <span>Tarification Boissons</span>
              </a>
            </li>

            <li>
              <a href="organisateur.php" class="nav-link px-3">
                <span class="me-2"><i class="bi bi-person-lines-fill"></i></span>
                <span>Comptes Organ.</span>
              </a>
            </li>';
              ?>
          <?php endif; ?>
           <?php if ($_SESSION['role'] == 'organisateur') : ?>
            <?php
                echo'
                 <li>
                  <div class="text-muted small fw-bold text-uppercase px-3 mb-3">
                    ESPACE ORGANISATEUR
                  </div>
                </li>
                ';
            ?>
            <?php endif; ?>

          <hr>
          <li>
            <a href="evenement.php" class="nav-link px-3">
              <span class="me-2"><i class="bi bi-table"></i></span>
              <span>Evenement</span>
            </a>
          </li>
          <li>
            <a href="tables.php" class="nav-link px-3">
              <span class="me-2"><i class="bi bi-table"></i></span>
              <span>Tables</span>
            </a>
          </li>
          <li>
            <a href="invites.php" class="nav-link px-3">
              <span class="me-2"><i class="bi bi-people"></i></span>
              <span>invités</span>
            </a>
          </li>
          <li>
            <a href="medias.php" class="nav-link px-3">
              <span class="me-2"><i class="bi bi-images"></i></span>
              <span>Medias</span>
            </a>
          </li>
          <li>
            <a href="boissons.php" class="nav-link px-3">
              <span class="me-2"><i class="bi bi-cup-straw"></i></span>
              <span>Boissons Even</span>
            </a>
          </li>
          <li>
            <a class="nav-link px-3 sidebar-link" data-bs-toggle="collapse" href="#layouts">
              <span class="me-2"><i class="bi bi-layout-split"></i></span>
              <span>Qr Code</span>
              <span class="ms-auto"><span class="right-icon"><i class="bi bi-chevron-down"></i></span></span>
            </a>
            <div class="collapse" id="layouts">
              <ul class="navbar-nav ps-3">
                <li>
                  <a href="genereQr.php" class="nav-link px-3">
                    <span class="me-2"><i class="fas fa-qrcode"></i></span>
                    <span>Genere Qr</span>
                  </a>
                </li>
                <li>
                  <a href="authen.php" class="nav-link px-3">
                    <span class="me-2"><i class="fas fa-camera"></i></span>
                    <span>Scanner</span>
                  </a>
                </li>
              </ul>
            </div>
          </li>
           <li>
                <a href="invites_login.php" class="nav-link px-3">
                  <span class="me-2"><i class="fa fa-sign-in-alt"></i></span>
                  <span>Connecter à L'invitation</span>
                </a>
            </li>
          <li>
            <a href="template_invitation.php" class="nav-link px-3">
              <span class="me-2"><i class="bi bi-cup-straw"></i></span>
              <span>Invitation</span>
            </a>
          </li>
        </ul>
      </nav>

      </div>
    </div>
   <!-- Main content -->
    <main class="mt-5 p-3 animate__animated animate__fadeIn">
        <div class="container">

          <div class="text-center mb-4">
            <div class="row fw-bold text-center mb-3">
              <div class="col-md-4 header">Boisson</div>
              <div class="col-md-4 header">Prix Unit</div>
              <div class="col-md-4 header">Modifier</div>
            </div>
          </div>

          <div class="container-scroll">
            

            <?php
              $stmt = $pdo->query("SELECT * FROM boisson");
              $boissons = $stmt->fetchAll(PDO::FETCH_ASSOC);

              foreach ($boissons as $boisson):
                $nom = htmlspecialchars($boisson['nom_boisson']);
                $prix_unitaire = (int) $boisson['prix_init'];
                $image = htmlspecialchars($boisson['urlimg']);
            ?>
              <div id="boisson_<?php echo htmlspecialchars($boisson['nom_boisson']); ?>" class="row align-items-center text-center boisson-row">
                <div class="col-md-4">
                  <img src="<?= $image ?>" alt="<?= $nom ?>" class="boisson-img">
                  <div class="boisson-nom"><?= $nom ?></div>
                </div>
                <div class="col-md-4 prix-unitaire"><?= number_format($prix_unitaire, 0, ',', ' ') ?> CDF</div>
                <div class="col-md-4">
                  <form class="form-inline" action="pricing_drink.php" method="POST">
                    <input type="hidden" name="boisson" value="<?= $nom ?>">
                    <input type="number" name="prix_actuel" class="form-control input-prix" min="1" placeholder="Nouveau prix" required>
                    <button type="submit" class="btn btn-update">Update</button>
                  </form>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
    </main>
       
   <script>
    // Recherche dynamique
      document.getElementById('searchInput').addEventListener('input', function () {
        const filter = this.value.toLowerCase();
        const rows = document.querySelectorAll('.boisson-row');

        rows.forEach(row => {
          const nom = row.querySelector('.boisson-nom').textContent.toLowerCase();
          if (nom.includes(filter)) {
            row.style.display = '';
          } else {
            row.style.display = 'none';
          }
        });
      });
    
    // Focus sur la boisson choisie
    window.addEventListener("DOMContentLoaded", function() {
        const urlParams = new URLSearchParams(window.location.search);
        const focusBoisson = urlParams.get('focus');
        if (focusBoisson) {
            const element = document.getElementById("boisson_" + focusBoisson);
            if (element) {
                element.scrollIntoView({ behavior: "smooth", block: "center" });
                element.style.backgroundColor = "#fff3cd"; // Highlight optionnel
                setTimeout(() => element.style.backgroundColor = "", 2000);
            }
        }
    });
</script>


    <script src="./js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@3.0.2/dist/chart.min.js"></script>
    <script src="./js/jquery-3.5.1.js"></script>
    <script src="./js/jquery.dataTables.min.js"></script>
    <script src="./js/dataTables.bootstrap5.min.js"></script>
    <script src="./js/script.js"></script>
  </body>
</html>
