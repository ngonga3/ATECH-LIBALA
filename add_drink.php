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
    <title>ATECH LIBALA - BOISSONS</title>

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
    height : 370px;
    overflow-y: auto;
    overflow-x: hidden;
  }

     .clock {
      font-size: 1.1rem;
      font-weight: bold;
      transition: color 0.5s ease;
      text-shadow: 1px 1px 2px rgba(218, 184, 18, 0.1);
      margin-left : 80px;
    }

    @keyframes disco {
      0% { color: red; }
      40% { color: orange; }
      70% { color: yellow; }
      100% { color: white; }
    }

    .disco {
      animation: disco 60s infinite;
    }
    #date{
      color : #fff;
      font-size: 1rem;
      margin-left : 90px;
      font-style:italic
    }
    .btn-boisson{
      margin-left : -80px;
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
              <a href="add_drink.php" class="nav-link px-3 active">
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
              <a href="boissons.php" class="nav-link px-3">
                <span class="me-2"><i class="bi bi-cup-straw"></i></span>
                <span>Boissons Even</span>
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
    <main class="mt-5 p-3 animate__animated animate__fadeIn">
      <!-- contenu boisson -->
      
      <div class="container-fluid content-boisson">
            <div class="row h-100">
              <!-- Formulaire AJOUT BOISSON -->
              <div class="col-sm-4 p-3 d-flex flex-column">
                <div class="bg-gold p-2 rounded">
                  <h5>AJOUTER BOISSON</h5>
                </div>
                <form action="add_drink.php" method="post" class="p-2 flex-grow-1" enctype="multipart/form-data">
                  <input type="text" class="form-control mb-3" name="nom_boisson" placeholder="Nom de la boisson" required>
                  <select class="form-select mb-3" name="type_boisson" required>
                    <option selected disabled>Type boisson...</option>
                    <option value="bière">Bière</option>
                    <option value="sucré">Sucré</option>
                    <option value="liqueur">Liqueur</option>
                  </select>
                  <div class="mb-3">
                    <label class="form-label">Image de la boisson</label>
                    <input class="form-control" type="file" name="image_boisson" required>
                  </div>
                  <button type="submit" name="ajouterBoisson" class="btn btn-success w-100">Ajouter Boisson</button>
                </form>
              </div>
                <?php
                            global $pdo;
                            if(isset($_POST['ajouterBoisson'])){
                                  $nom_boisson = $_POST['nom_boisson'];
                                  $type_boisson = $_POST['type_boisson'];
                                  $creer_par = $organisateur;
                                  
                                  //charger l'image 
                                  $image_name = $_FILES['image_boisson']['name'];
                                  $image_tmp = $_FILES['image_boisson']['tmp_name'];
                                  $image_folder = "drinks/";
                                  $image_path = $image_folder.$image_name;

                                  if(move_uploaded_file($image_tmp, $image_path)){
                                        if(!siBoissonExiste($nom_boisson)){
                                        
                                                        $sql = "INSERT INTO boisson (nom_boisson, type_boisson, urlimg, creer_par) VALUES (:nom_boisson, :type_boisson, :urlimg, :creer_par)";
                                
                                                        $stmt = $pdo->prepare($sql);
                                                        
                                                        // Lier les paramètres
                                                        $stmt->bindParam(':nom_boisson', $nom_boisson);
                                                        $stmt->bindParam(':type_boisson', $type_boisson);
                                                        $stmt->bindParam(':urlimg', $image_path);
                                                        $stmt->bindParam(':creer_par', $creer_par);
                                                        if($stmt->execute()){
                                                          echo "<script>alert('Boisson ajouté avec succès')</script>";
                                                        }
                                                        else{
                                                          echo "<script>alert('Erreur d'ajout de la boisson')</script>";
                                                        }
                                                }

                                        }
                                        else{
                                          echo "<script>alert('Cette boisson existe déjà')</script>";
                                        }
                                  }
                              


                        ?>
              <!-- Section BOISSONS DISPONIBLES -->
              <div class="col-sm-8 p-3 d-flex flex-column border-start border-warning">
                <div class="bg-gold p-2 d-flex justify-content-between align-items-center rounded">
                  <h4 class="m-1">BOISSONS DISPONIBLES</h4>
                  <input class="form-control w-50" type="search" placeholder="Search" id="rechercheBoisson">
                </div>

                <div class="conteneur-nourriture">
                  <div class="row">
                    <?php
                    include_once 'TRAITEMENTS/connection.php';
                    global $pdo;

                    $stmt = $pdo->query("SELECT * FROM boisson");
                    $boissons = $stmt->fetchAll(PDO::FETCH_ASSOC);

                    if ($boissons) {
                      foreach ($boissons as $boisson) {
                        echo '<div class="col-sm-3 p-2">';
                        echo '  <div class="card carte-biere">';
                        echo '    <div class="card-body">';
                        echo '      <div class="d-flex justify-content-between">';
                        echo '        <a href="add_drink.php?id_boisson=' . $boisson['id'] . '" onclick="return confirm(\'Supprimer cette boisson ?\')"><i class="bi bi-trash"></i></a>';
                        echo '      </div>';
                        echo '      <img src="' . htmlspecialchars($boisson['urlimg']) . '" alt="" class="drink-image">';
                        echo '      <p class="text-center mb-0" style="font-size: 12px;">' . htmlspecialchars($boisson['nom_boisson']) . '</p>';
                        echo '    </div>';
                        echo '  </div>';
                        echo '</div>';
                      }
                    } else {
                      echo '<p class="text-white w">Aucune boisson trouvée.</p>';
                    }

                    if (isset($_GET['id_boisson'])) {
                      deleteBoisson($_GET['id_boisson']);
                    }
                    ?>
                  </div>
                </div>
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

    <script>
      document.getElementById("rechercheBoisson").addEventListener("keyup", function() {
        let filtre = this.value.toLowerCase();
        let cartes = document.querySelectorAll(".carte-biere");

        cartes.forEach(function(carte) {
          let texte = carte.textContent.toLowerCase();
          carte.parentElement.style.display = texte.includes(filtre) ? "" : "none";
        });
      });
    </script>
  </body>
</html>



<!-- Exemple simplifié de ta structure -->


