<?php
  session_start();
  $organisateur = $_SESSION['user_id'];
  $nom_org = $_SESSION['prenom'];
  include_once 'TRAITEMENTS/fonctions.php';

?>

<?php
  
    global $pdo;
    if(isset($_POST['ajouterMedia'])) {
        $type_media = $_POST['type_media'];
        $creer_par = $organisateur;
        
        // Vérifier si un fichier a été téléchargé
        if(isset($_FILES['mediaFile']) && $_FILES['mediaFile']['error'] == 0) {
            // Charger le fichier média
            $media_name = $_FILES['mediaFile']['name'];
            $media_tmp = $_FILES['mediaFile']['tmp_name'];
            $media_folder = "Medias/";
            
            // Créer le dossier s'il n'existe pas
            if(!file_exists($media_folder)) {
                mkdir($media_folder, 0777, true);
            }
            
            $media_path = $media_folder . $media_name;
            
            if(move_uploaded_file($media_tmp, $media_path)) {
                
              //verifier si le medias existe deja 
              if(siMediasExiste($media_path)) {
                echo "<script>alert('Le media existe déjà')</script>";
              }else if(!siMediasExiste($media_path)){
                
              
                $sql = "INSERT INTO medias (url_media, type_media, creer_par) VALUES (:url_media, :type_media, :creer_par)";
                
                try {
                    $stmt = $pdo->prepare($sql);
                    
                    // Lier les paramètres
                    $stmt->bindParam(':url_media', $media_path);
                    $stmt->bindParam(':type_media', $type_media);
                    $stmt->bindParam(':creer_par', $creer_par);
                    
                    if($stmt->execute()) {
                        echo "<script>alert('Media ajouté avec succès...')</script>";
                    } else {
                        echo "<script>alert('Erreur d\'ajout du media')</script>";
                    }
                } catch(PDOException $e) {
                    echo "<script>alert('Erreur de base de données: " . $e->getMessage() . "')</script>";
                }
              }
            } else {
                echo "<script>alert('Erreur lors du téléchargement du fichier')</script>";
            }
        } else {
            echo "<script>alert('Veuillez sélectionner un fichier')</script>";
        }
    }

    //suppression de la photos de l'evenement
    if(isset($_GET['idimages'])){
      $id_image = $_GET['idimages'];
      supprimerMedia($id_image);
    }

    //suppression de la video et enveler dans le dossier Medias
    if(isset($_GET['idvideos'])){
      $id_video = $_GET['idvideos'];
      supprimerVideo($id_video);
    }
    
?>


<!DOCTYPE html>
<html lang="en">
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
    <title>Atech Libala | Medias Evenemenent</title>
    <style>
        /* Style de la modale */
        .modal-container {
            display: none; /* Caché par défaut */
            position: fixed;
            z-index: 1000;
            padding-top: 10%;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.8);
            text-align: center;
        }

        /* Image agrandie */
        .modal-content {
            display: inline-block;
            max-width: 60%;
            max-height: 60%;
            border-radius: 10px;
            box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);
            margin-left:100px;
            height: 500px;
            width: auto;
        }

        /* Bouton de fermeture */
        .close {
            position: absolute;
            top: 20px;
            right: 35px;
            color: white;
            font-size: 40px;
            font-weight: bold;
            cursor: pointer;
        }

        /* Style de l'icône corbeille */
        .col-formulaire:hover .delete-icon {
            display: block !important;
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
              <a href="invites.php" class="nav-link px-3 ">
                <span class="me-2"><i class="bi bi-people"></i></span>
                <span>invités</span>
              </a>
            </li>
            
            <li>
              <a href="medias.php" class="nav-link px-3 active">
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
    </div>

    <!-- LE CONTENU PRINCIPAL DE MEDIAS -->
    <main class="mt-5 pt-3 animate__animated animate__fadeIn">
    <div class="container-fluid">
        <div class="row conteneur-media">
            
            <!--** Formulaire Médias **-->
            <div class="col-md-4 col-formulaire">
                <div class="row">
                    <div class="col-md-12">
                        <p class="section-title">Ajouter Médias</p>
                    </div>
                </div>
                <form action="medias.php" method="post" enctype="multipart/form-data">
                    <div class="card-body border">
                        <input type="file" class="form-control mt-3" id="mediaFile" name="mediaFile">
                        <select class="form-select mt-3" id="mediaType" name="type_media">
                            <option selected>Select...</option>
                            <option value="photo">Photo</option>
                            <option value="video">Vidéo</option>
                        </select>
                        <button class="btn btn-success w-100 mt-3" type="submit" name="ajouterMedia">AJOUTER</button>
                    </div>
                </form>
            </div>

            <!--** Section Photos **-->
            <div class="col-md-8" >
                <div class="row">
                    <div class="col-md-12 text-center">
                        <p class="section-title">PHOTOS MARIAGE</p>
                    </div>
                </div>
                
                <div class="row  border border-dark conteneur-img">

                <?php
                $photos = afficherMediasPhoto($organisateur);
                if($photos) {
                    foreach ($photos as $photo) {
                      echo '
                      <div class="col-md-4 p-2 col-formulaire">
                          <div class="position-relative">
                              <img src="' . htmlspecialchars($photo['url_media']) . '" class="img-thumbnail img-hover" alt="Photo mariage"
                              style="max-width: 100%; height: 180px;">
                              <!-- Icône corbeille affichée au survol -->
                              <a href="medias.php?idimages=' . $photo['id'] . '" class="delete-icon" onclick="return confirm(\'Voulez-vous vraiment supprimer cette image ?\');"
                              style="text-decoration: none; color: red;">
                                  <div class="position-absolute top-0 end-0 d-none delete-icon" style="cursor: pointer; font-size:20px; background-color: rgba(28, 12, 12, 0.7); padding: 5px; border-radius: 3px; margin: 5px;">
                                      <i class="fas fa-trash-alt"></i>
                                  </div>
                              </a>
                          </div>
                      </div>';
                    }
                }else{
                     echo '<p class="text-center alert alert-danger">Aucune photo disponible.</p>';
                     
                }
                ?>
                
               
                </div>
            </div>
        </div>

        <!--** Conteneur de l'image agrandie **-->
        <div id="imageModal" class="modal-container">
            <span class="close">&times;</span>
            <img class="modal-content" id="modalImage">
        </div>

        <!--** Section Vidéo **-->
        <div class="row p-4">
            <div class="col-md-12 text-center">
                <p class="section-title">VIDÉO MARIAGE</p>
            </div>

            <div class="col-md-4"></div>
            <div class="col-md-4 mt-3">

            <?php 
                $videos = afficherVideoEvenement($organisateur);
                if($videos) {
                    foreach ($videos as $video) {
                      echo '
                      <div class="col-md-12 p-2 col-formulaire">
                          <div class="position-relative">
                              <video controls class="w-100">
                                  <source src="' . htmlspecialchars($video['url_media']) . '" type="video/mp4">
                              </video>
                              <!-- Icône corbeille affichée au survol -->
                              <a href="medias.php?idvideos=' . $video['id'] . '" class="delete-icon" onclick="return confirm(\'Voulez-vous vraiment supprimer cette vidéo ?\');"
                              style="text-decoration: none; color: red;">
                              <div class="position-absolute top-0 end-0 d-none delete-icon" style="cursor: pointer; font-size:20px; background-color: rgba(28, 12, 12, 0.7); padding: 5px; border-radius: 3px; margin: 5px;" onclick="deleteVideo(' . htmlspecialchars($video['id']) . ')">
                                  <i class="fas fa-trash-alt"></i>
                              </div>
                              </a>
                          </div>
                      </div>';
                    }
                      }else{
                          echo '<p class="text-center alert alert-danger">Aucune vidéo disponible.</p>';
                      }
                ?>
            
            </div>
            <div class="col-md-4"></div>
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
    document.addEventListener("DOMContentLoaded", function () {
        const modal = document.getElementById("imageModal");
        const modalImg = document.getElementById("modalImage");
        const closeModal = document.querySelector(".close");
        const images = document.querySelectorAll(".img-thumbnail");

        images.forEach(img => {
            img.addEventListener("click", function () {
                modal.style.display = "block";
                modalImg.src = this.src;
            });
        });

        closeModal.addEventListener("click", function () {
            modal.style.display = "none";
        });

        // Fermer la modale en cliquant en dehors de l'image
        modal.addEventListener("click", function (e) {
            if (e.target === modal) {
                modal.style.display = "none";
            }
        });
    });
</script>


  </body>
</html>
