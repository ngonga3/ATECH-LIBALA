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
    <script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://unpkg.com/gijgo@1.9.14/js/gijgo.min.js" type="text/javascript"></script>
    <link href="https://unpkg.com/gijgo@1.9.14/css/gijgo.min.css" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="css/style.css" />
    <title>Atech Libala - QR CODE</title>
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
       
             <li>
              <div class="text-muted small fw-bold text-uppercase px-3 mb-3">
                ESPACE ADMINISTRATEUR
              </div>
            </li>
           <?php if ($_SESSION['role'] !== 'organisateur') : ?>
            <?php 
              echo'<li>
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
              <a href="invites.php" class="nav-link px-3 ">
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
              <a href="boissons.php" class="nav-link px-3">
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
                <span class="active">Qr Code</span>
                <span class="ms-auto">
                  <span class="right-icon">
                    <i class="bi bi-chevron-down"></i>
                  </span>
                </span>
              </a>
              <div class="collapse" id="layouts">
                <ul class="navbar-nav ps-3">
                      <li>
                        <a href="genereQr.php" class="nav-link px-3 active">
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
                   <span class="me-2"></i></span>
                   <span>Invitation</span>
                </a>
            </li> 
                 

          </ul>
         </nav>
      </div>
    </div>
    <!-- offcanvas -->
      <main class="mt-5 animate__animated animate__fadeIn">

        <div class="container-fluid content-boisson">
            <div class="row">
                <!-- LES BOISSONS DISPONIBLES -->
                <div class="col-sm-4 p-3 border-start">
                    <div class="row border p-2 bg-gold mb-3">
                        <div class="col-sm-12">
                            <h4 class="p-0">
                                GENERER CODE QR
                            </h4> 
                        </div>          
                    </div>

                    <!-- LES CARTES DES BOISSONS DISPONIBLES -->
                    <div class="row me-2 cont-boiss-dispo border-bottom">
                        <div class="col-sm-12">
                            <div class="row">
                                 <div class="col-sm-3"></div>
                                 <div class="col-sm-6">
                                    <img src="images/qr.png" alt="" style="width:150px; height:150px;">
                                </div>
                                <div class="col-sm-3"></div>
                            </div>
                        <form action="genereQr.php" method="post">
                            <div class="row">
                                <div class="col-sm-12">
                                    <button class="btn btn-success" type="submit" name="genererQr">
                                        Générer QR
                                    </button>
                                </div>
                            </div>
                      </form>           
                        
                        </div>

                    </div>
            </div>

            <!-- LESINVITES DE L'EVENEMENT  -->
            <div class="col-sm-8 p-3">
                        <div class="row border p-2 bg-gold mb-3">
                            <div class="col-sm-12">
                                <h4 class="p-0">
                                    QR CODE EVENEMENT
                                </h4>
                            </div>
                        </div>

                    <!--TABLES DES BOISSONS DE L'EVENEMENT-->
                    <div class="row cont-boiss-dispo border-bottom-warning">
                       
                          <?php
                          
                                  require __DIR__ . '/vendor/autoload.php';

                                  use Endroid\QrCode\Builder\Builder;
                                  use Endroid\QrCode\Writer\PngWriter;
                                  
                                  if(isset($_POST['genererQr'])) {
                                     
                                  global $pdo;

                                  // Code de l'événement (ex. via GET ou SESSION)
                                  $donnees = recupererCodeEvent($organisateur);
                                  $code_evenement = isset($donnees['code_even']) ? $donnees['code_even'] : null;

                                  $qrDir = __DIR__ . "/qrcodes/$code_evenement";

                                  // Créer le dossier de l’événement s’il n’existe pas
                                  if (!file_exists($qrDir)) {
                                      mkdir($qrDir, 0755, true);
                                  }

                                  // Récupérer les invités liés à l’événement
                                  $stmt = $pdo->prepare("SELECT invites.id, invites.appellation, invites.nom, invites.prenom, tables_evenement.nom_table
                                  FROM invites INNER JOIN tables_evenement ON invites.table_invite = tables_evenement.id
                                  WHERE invites.creer_par = ?");
                                  $stmt->execute([$organisateur]);
                                  $invites = $stmt->fetchAll(PDO::FETCH_ASSOC);

                                  $logoPath ='images/logoo.png'; // Chemin vers ton logo

                                  // Générer et sauvegarder les QR codes
                                  foreach ($invites as $invite) {
                                    $appellation = "";

                                    switch ($invite['appellation']) {
                                        case 'Mr':
                                            $appellation = 'Monsieur';
                                            break;

                                        case 'Mme':
                                            $appellation = 'Madame';
                                            break;

                                        case 'Mlle':
                                            $appellation = 'Mademoiselle';
                                            break;

                                        default:
                                            $appellation = 'Couple';
                                            break;
                                    }

                                     $url = "http://localhost/LIBALA%20MARIAGE%20V2/invites_login.php";
                                     
                                    $text =$invite['id'] . " ATECH LIBALA - Invitation\n" .
                                          "Vous êtes: " ."\n". $appellation . " " .
                                          strtoupper($invite['prenom']) . " " .
                                          " " . strtoupper($invite['nom']) . "\n" .
                                          "Table: " . strtoupper($invite['nom_table']) ;

                                      $filename = "invite_" . strtoupper($invite['prenom']) . ' ' . strtoupper($invite['nom']) . ".png";
                                      $filepath = "$qrDir/$filename";

                                      if (!file_exists($filepath)) {
                                          $result = Builder::create()
                                              ->writer(new PngWriter())
                                              ->data($text)
                                              ->size(300)
                                              ->margin(10)
                                              ->logoPath($logoPath) 
                                              ->logoResizeToWidth(50)         // Ajuster selon la taille du QR
                                              ->logoResizeToHeight(50)
                                              ->build();
                                          $result->saveToFile($filepath);
                                      }
                                      
                                      echo '<div class="row">';

                                    // Chemin du fichier QR code

                                        echo '<div class="col-sm-3 p-2">';
                                        echo '  <div class="card border carte-biere">';
                                        echo '    <div class="card-body text-center">';
                                        echo '      <div>';
                                        echo '        <img src="qrcodes/' . htmlspecialchars($code_evenement) . '/' . htmlspecialchars($filename) . '" alt="QR Code" class="img-fluid">';
                                        echo '        <div style="font-size:12px; margin-top:5px;">' . strtoupper(htmlspecialchars($invite['prenom'])) . ' ' . strtoupper(htmlspecialchars($invite['nom'])) . '</div>';
                                        echo '      </div>';
                                        echo '    </div>';
                                        echo '  </div>';
                                        echo '</div>';
                                  
                                        echo '</div>'; // Fin de la ligne

                                     
                                  }
                                }
                           ?>

        <?php
                /*
                require __DIR__ . '/vendor/autoload.php';

                use Endroid\QrCode\Builder\Builder;
                use Endroid\QrCode\Writer\PngWriter;

                if (isset($_POST['genererQr'])) {

                    global $pdo;

                    // Récupération du code de l'événement
                    $donnees = recupererCodeEvent($organisateur);
                    $code_evenement = isset($donnees['code_even']) ? $donnees['code_even'] : null;

                    $qrDir = __DIR__ . "/qrcodes/$code_evenement";

                    // Créer le dossier s’il n’existe pas
                    if (!file_exists($qrDir)) {
                        mkdir($qrDir, 0755, true);
                    }

                    // Récupérer les invités
                    $stmt = $pdo->prepare("SELECT invites.id, invites.appellation, invites.nom, invites.prenom, tables_evenement.nom_table
                        FROM invites
                        INNER JOIN tables_evenement ON invites.table_invite = tables_evenement.id
                        WHERE invites.creer_par = ?");
                    $stmt->execute([$organisateur]);
                    $invites = $stmt->fetchAll(PDO::FETCH_ASSOC);

                    $logoPath = 'images/logoo.png'; // Logo du QR

                    foreach ($invites as $invite) {
                        $appellation = '';
                        if ($invite['appellation'] == 'Mr') {
                            $appellation = 'Monsieur';
                        } else if ($invite['appellation'] == 'Mme') {
                            $appellation = 'Madame';
                        } else if ($invite['appellation'] == 'Mlle') {
                            $appellation = 'Mademoiselle';
                        }

                        // ✅ Lien personnalisé unique pour chaque invité
                        $url = "https://tonsite.com/invites_login.php?id=" . urlencode($invite['id']);

                        // ✅ Le QR code encode uniquement ce lien
                        $text = $url;

                        // ✅ Nom du fichier
                        $filename = "invite_" . strtoupper($invite['prenom']) . ' ' . strtoupper($invite['nom']) . ".png";
                        $filepath = "$qrDir/$filename";

                        // Génération du QR code
                        if (!file_exists($filepath)) {
                            $result = Builder::create()
                                ->writer(new PngWriter())
                                ->data($text)
                                ->size(300)
                                ->margin(10)
                                ->logoPath($logoPath)
                                ->logoResizeToWidth(50)
                                ->logoResizeToHeight(50)
                                ->build();
                            $result->saveToFile($filepath);
                        }

                        // ✅ Affichage de l’invité + QR code
                        echo '<div class="row">';
                        echo '  <div class="col-sm-3 p-2">';
                        echo '    <div class="card border carte-biere">';
                        echo '      <div class="card-body text-center">';
                        echo '        <div>';
                        echo '          <img src="qrcodes/' . htmlspecialchars($code_evenement) . '/' . htmlspecialchars($filename) . '" alt="QR Code" class="img-fluid">';
                        echo '          <div style="font-size:12px; margin-top:5px;">' . strtoupper(htmlspecialchars($invite['prenom'])) . ' ' . strtoupper(htmlspecialchars($invite['nom'])) . '</div>';
                        echo '          <div style="font-size:12px; color:blue;">Voir votre invitation</div>'; // Texte stylisé (optionnel)
                        echo '        </div>';
                        echo '      </div>';
                        echo '    </div>';
                        echo '  </div>';
                        echo '</div>';
                    }
                }
                    */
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
