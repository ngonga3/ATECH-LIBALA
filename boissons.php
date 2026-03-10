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
    <link rel="stylesheet" href="css\bootstrap.min.css" />
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css"
    />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

    <link rel="stylesheet" href="css\dataTables.bootstrap5.min.css" />
    <link rel="stylesheet" href="css\style.css" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <title>Atech Libala - Boissons</title>
     <style>
  .image-hover {
    position: relative;
    overflow: hidden;
    height: 150px; /* hauteur fixe pour uniformiser */
  }

  .image-hover img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
  }

  .image-hover .overlay {
    position: absolute;
    bottom: 0;
    background: rgba(66, 65, 61, 0.68); /* fond doré semi-transparent */
    color: #fff;
    width: 100%;
    transform: translateY(100%);
    transition: transform 0.3s ease;
    padding: 10px;
    text-align: center;
  }

  .image-hover:hover .overlay {
    transform: translateY(0);
  }
  
  #main-nourriture, #main-boisson {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    overflow: hidden; 
    background-color: #fff;
    z-index: 1000; 
  }
  .conteneur-nourriture {
    height : 440px;
    overflow-y: auto;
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
          >Libala_Mariage
        </a>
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
                <span class="me-2"><i class="bi bi-images"></i></i></span>
                <span>Medias</span>
              </a>
            </li>

            <li>
              <a href="boissons.php" class="nav-link px-3 active">
                <span class="me-2"><i class="bi bi-cup-straw"></i></span>
                <span>Boissons</span>
              </a>
            </li>

            <li>
              <a
                class="nav-link px-3 sidebar-link"
                data-bs-toggle="collapse"
                href="#layouts"
              >
                <span class="me-2"><i class="bi bi-layout-split"></i></span>
                <span>Qr Code</span>
                <span class="ms-auto">
                  <span class="right-icon">
                    <i class="bi bi-chevron-down"></i>
                  </span>
                </span>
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
                          <span class="me-2">
                               <i class="fas fa-camera"></i>
                          </span>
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
  <main id="main-boisson-evenement" class="mt-5 p-0 animate__animated animate__fadeIn">
    <div class="container-fluid content-boisson">
        <div class="row">
            <!-- Colonne gauche -->
            <div class="col-md-4 p-3">
                <div class="row border p-2 bg-gold">
                    <div class="col-12">
                        <h5 class="p-1">BOISSONS EVENEMENT</h5>
                    </div>
                </div>

                <!-- Table des boissons de l'événement -->
                <div class="row cont-boiss-dispo mt-2">
                    <div class="col-12">
                        <?php
                        global $pdo;

                        $sql = "SELECT boisson.urlimg, boisson.nom_boisson, boisson_evenement.id_boisson 
                                FROM boisson_evenement 
                                INNER JOIN boisson ON boisson_evenement.id_boisson = boisson.id 
                                WHERE boisson_evenement.creer_par = $organisateur";
                        $stmt = $pdo->prepare($sql);
                        $stmt->execute();

                        $boissons = $stmt->fetchAll(PDO::FETCH_ASSOC);

                        if ($boissons) {
                            echo '<table class="table table-striped">';
                            echo '<thead>';
                            echo '<tr>';
                            echo '<th scope="col">#</th>';
                            echo '<th scope="col">Image</th>';
                            echo '<th scope="col">Boisson</th>';
                            echo '<th scope="col">Action</th>';
                            echo '</tr>';
                            echo '</thead>';
                            echo '<tbody>';
                            $compte = 1;
                            foreach ($boissons as $boisson) {
                                echo '<tr>';
                                echo '<th scope="row">' . htmlspecialchars($compte) . '</th>';
                                echo '<td><img src="' . htmlspecialchars($boisson['urlimg']) . '" alt="' . htmlspecialchars($boisson['nom_boisson']) . '" class="drink-image"></td>';
                                echo '<td>' . htmlspecialchars($boisson['nom_boisson']) . '</td>';
                                echo '<td><a href="boissons.php?id_boisson=' . $boisson['id_boisson'] . '" onclick="return confirm(\'Êtes-vous sûr de vouloir supprimer cette boisson ?\');"><i class="bi bi-trash"></i></a></td>';
                                echo '</tr>';
                                $compte++;
                            }
                            echo '</tbody>';
                            echo '</table>';
                        } else {
                            echo '<tr>';  
                            echo "<td colspan='4'><div class='alert alert-danger mt-1'>Aucune boisson trouvée.</div></td>";
                            echo '</tr>';
                        }

                        if (isset($_GET['id_boisson'])) {
                            $id_boisson = $_GET['id_boisson'];
                            suprimerBoissonEven($id_boisson);
                        }
                        ?>
                    </div>
                </div>
            </div>

            <!-- Colonne droite -->
            <div class="col-md-8 p-3 border-start">
                <form action="boissons.php" method="POST">
                    <div class="row border p-2 bg-gold">
                        <div class="col-md-4">
                            <h4 class="p-0">BOISSONS</h4> 
                        </div>
                        <div class="col-md-4">
                            
                        </div>
                        <div class="col-md-4 text-end">
                            <button class="btn btn-success p-1" type="submit" name="ajout_boisson_even">+AJOUTER</button>
                        </div>
                    </div>

                    <!-- Cartes des boissons disponibles -->
                    <div class="row me-2 cont-boiss-dispo mt-2">
                        <?php
                        global $pdo;
                        $sql = "SELECT * FROM boisson";
                        $stmt = $pdo->prepare($sql);
                        $stmt->execute();
                        $boissons = $stmt->fetchAll(PDO::FETCH_ASSOC);

                        if ($boissons) {
                            foreach ($boissons as $boisson) {
                                echo '<div class="col-sm-6 col-md-3 p-2">';
                                echo '<div class="card border carte-biere">';
                                echo '<div class="card-body">';
                                echo '<div class="checkbox check-icon">';
                                echo '<input type="checkbox" name="preferences[]" value="' . $boisson['id'] . '">';
                                echo '</div>';
                                echo '<div>';
                                echo '<img src="' . htmlspecialchars($boisson['urlimg']) . '" alt="' . htmlspecialchars($boisson['nom_boisson']) . '" class="drink-image">';
                                echo '<div style="font-size:12px">' . htmlspecialchars($boisson['nom_boisson']) . '</div>';
                                echo '</div>';
                                echo '</div>';
                                echo '</div>';
                                echo '</div>';
                            }
                        } else {
                            echo '<div class="col-12"><div class="alert alert-info">Aucune boisson trouvée.</div></div>';
                        }
                        ?>
                    </div>
                </form>

              <?php
                if (isset($_POST['ajout_boisson_even'])) {
                    global $pdo;
                    try {
                        if (isset($_POST['preferences']) && is_array($_POST['preferences'])) {
                            $stmt = $pdo->prepare("INSERT INTO boisson_evenement (id_boisson, creer_par) VALUES (:id_boisson, :creer_par)");

                            foreach ($_POST['preferences'] as $option) {
                                if (!siBoissonEvenExiste($option, $organisateur)) {
                                    $stmt->execute([
                                        'id_boisson' => $option,
                                        'creer_par' => $organisateur
                                    ]);
                                    echo "<script>alert('Boisson ajoutée à l\'événement avec succès !');</script>";
                                } else {
                                    echo "<script>alert('Cette boisson existe déjà dans l\'événement !');</script>";
                                }
                            }
                        } else {
                            echo "<script>alert('Aucune boisson sélectionnée.');</script>";
                        }
                    } catch (PDOException $e) {
                        // Gestion des erreurs
                    }
                }
              ?>
            </div>
        </div>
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
