<?php
  session_start();
  $organisateur = $_SESSION['user_id'];
  $nom_org = $_SESSION['prenom'];
  include_once 'TRAITEMENTS/fonctions.php'; 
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
    <title>Atech Libala | Administration</title>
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
              <a href="atech_libala.php" class="nav-link px-3 active">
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
              <a href="pricing_drink.php" class="nav-link px-3">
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
    <!-- offcanvas -->
    <main class="mt-5 pt-3 animate__animated animate__fadeIn">
      <div class="container-fluid">
  
        <div class="row">
         
          <div class="col-md-3 p-1">
            <!--
            <button class="btn btn-primary btn-sm p-3" data-bs-toggle="modal" data-bs-target="#addEventModal">
              <i class="fas fa-plus me-2"></i>Add New Event
            </button>
             -->

          </div>
        </div>
        <div class="row">
          <div class="col-md-3 mb-3">
            <div class="card bg-primary text-white h-100">
              <div class="card-body py-5">Total Evenements
                <h2 class="card-text">
                  <?php 
                    $count = compterEvenement();
                    echo $count['nb_evenement'];
                  ?>
                </h2>
              </div>
              <div class="card-footer d-flex">
                Voir Details
                <span class="ms-auto">
                  <i class="bi bi-chevron-right"></i>
                </span>
              </div>
            </div>
          </div>
          <div class="col-md-3 mb-3">
            <div class="card bg-warning text-dark h-100">
              <div class="card-body py-5">Events en cours...
                <h2 class="card-text">
                  <?php 
                    $count = compterEvenementEnAttente();
                    echo $count['nb_evenement_en_attente'];
                  ?>
                </h2>
              </div>
              <div class="card-footer d-flex">
                Voir Details
                <span class="ms-auto">
                  <i class="bi bi-chevron-right"></i>
                </span>
              </div>
            </div>
          </div>
          <div class="col-md-3 mb-3">
            <div class="card bg-success text-white h-100">
              <div class="card-body py-5">Evenement reussi(s)
                <h2 class="card-text">
                  <?php 
                    $count = compterEvenementSucces();
                    echo $count['nb_evenement_succes'];
                  ?>
                </h2>
              </div>
              <div class="card-footer d-flex">
                Voir Details
                <span class="ms-auto">
                  <i class="bi bi-chevron-right"></i>
                </span>
              </div>
            </div>
          </div>
          <div class="col-md-3 mb-3">
            <div class="card bg-danger text-white h-100">
              <div class="card-body py-5">Argent Gagné
                <h2 class="card-text">
                  <?php 
                    $count = argentGagne();
                    echo number_format($count['total_argent'], 1, '.', ',');
                  ?> $
                </h2>
              </div>
              <div class="card-footer d-flex">
                Voir Details
                <span class="ms-auto">
                  <i class="bi bi-chevron-right"></i>
                </span>
              </div>
            </div>
          </div>
        </div>

        <!-- La table de données de tous les évènements -->

        <div class="row">
          <div class="col-md-12 mb-3">
            <div class="card">
              <div class="card-header">
                <span><i class="bi bi-table me-2"></i></span>Table des Evenements Libala
              </div>
              <div class="card-body">
                <div class="table-responsive">
                  <table
                    id="example"
                    class="table table-striped data-table"
                    style="width: 100%"
                  >
                    <thead>
                      <tr>
                        <th>Code</th>
                        <th>Couple</th>
                        <th>Lieu</th>
                        <th>Date</th>
                        <th>Type Even.</th>
                        <th>Nombre</th>
                        <th>Etat</th>
                      </tr>
                    </thead>
                    <tbody>
              <?php
                $evenements = afficherEvenement();
                $stat_green = '<span class="badge bg-success" style="border-radius: 60px;">Reussi</span>';
                //$stat_red = '<span class="badge bg-danger" style="border-radius: 60px;">Pending</span>';
                $stat_yellow = '<span class="badge bg-warning text-dark" style="border-radius: 60px;">En cours...</span>';

                $today = new DateTime();

                foreach ($evenements as $evenement) {
                    echo '<tr>';
                    echo '<td>' . htmlspecialchars($evenement['code_even']) . '</td>';
                    echo '<td>' . htmlspecialchars($evenement['nom_couple']) . '</td>';
                    echo '<td>' . htmlspecialchars($evenement['lieu_mariage']) . '</td>';
                    echo '<td>' . htmlspecialchars($evenement['date_mariage']) . '</td>';
                    echo '<td>' . htmlspecialchars($evenement['type_evenement']) . '</td>';
                    echo '<td>' . htmlspecialchars($evenement['nbre_invite']) . '</td>';

                    $eventDate = DateTime::createFromFormat('Y-m-d', $evenement['date_mariage']);

                    if ($eventDate && $eventDate > $today) {
                        echo '<td>' . $stat_yellow . '</td>';
                    } elseif ($eventDate && $eventDate < $today) {
                        echo '<td>' . $stat_green . '</td>';
                    } else {
                        echo '<td>' . $stat_yellow . '</td>';
                    }
                    
                    echo '</tr>';
                }
                ?>
                    </tbody>
                    <tfoot>
                      <tr>
                        <th>Code</th>
                        <th>Couple</th>
                        <th>Lieu</th>
                        <th>Date</th>
                        <th>Type Even.</th>
                        <th>Nombre</th>
                        <th>Etat</th>
                      </tr>
                    </tfoot>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!-- fin de La table de données de tous les évènements -->
      </div>
    </main>
    <script src="./js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@3.0.2/dist/chart.min.js"></script>
    <script src="./js/jquery-3.5.1.js"></script>
    <script src="./js/jquery.dataTables.min.js"></script>
    <script src="./js/dataTables.bootstrap5.min.js"></script>
    <script src="./js/script.js"></script>
  </body>
</html>
