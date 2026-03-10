<?php
   include_once 'TRAITEMENTS/connection.php';
   include_once 'TRAITEMENTS/fonctions.php'
   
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
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/dataTables.bootstrap5.min.css" />
    <link rel="stylesheet" href="css/style.css" />
    <title>Modification de la boisson</title>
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
                class="form-control"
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
                <li><a class="dropdown-item" href="#">Action</a></li>
                <li><a class="dropdown-item" href="#">Another action</a></li>
                <li>
                  <a class="dropdown-item" href="#">Something else here</a>
                </li>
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
              <div class="text-muted small fw-bold text-uppercase px-3">
                ESPACE ADMINISTRATEUR
              </div>
            </li>
            <li>
              <a href="#" class="nav-link px-3">
                <span class="me-2"><i class="bi bi-speedometer2"></i></span>
                <span>Tableau de Bord</span>
              </a>
            </li>
            <li class="my-4"><hr class="dropdown-divider bg-light" /></li>
            <li>
              <div class="text-muted small fw-bold text-uppercase px-3 mb-3">
                Administration
              </div>
            </li>
            <li>
              <a
                class="nav-link px-3 sidebar-link"
                data-bs-toggle="collapse"
                href="#layouts"
              >
                <span class="me-2"><i class="bi bi-layout-split"></i></span>
                <span>Evenements</span>
                <span class="ms-auto">
                  <span class="right-icon">
                    <i class="bi bi-chevron-down"></i>
                  </span>
                </span>
              </a>
              <div class="collapse" id="layouts">
                <ul class="navbar-nav ps-3">
                  <li>
                    <a href="index.php" class="nav-link px-3">
                      <span class="me-2"
                        ><i class="las la-ring"></i></span>
                      <span>Mariages</span>
                    </a>
                  </li>
                </ul>
              </div>
            </li>
  
            <li>
              <a href="add_drink.php" class="nav-link px-3 active">
                <span class="me-2"><i class="bi bi-cup-straw"></i></span>
                <span>Boissons</span>
              </a>
            </li>
            <li>
              <a href="organisateur.php" class="nav-link px-3">
                <span class="me-2"><i class="bi bi-person-fill"></i></span>
                <span>Organisateur</span>
              </a>
            </li>


          </ul>
        </nav>
      </div>
    </div>
    <!-- offcanvas -->
    <main class="mt-5 pt-3">
      <div class="container-fluid content-boisson">
        <div class="row">
            <div class="col-sm-4 p-3">
                 <div class="row col-sm-12 border p-2 bg-warning">
                    <div class="">
                        <h5 class="p-1">
                           AJOUTER BOISSON
                        </h5>
                    </div>
                 </div>
                 <!--TABLES DES BOISSONS DE L'EVENEMENT-->
                 <div class="row cont-boiss-dispo">
                     <div class="col-sm-12">
                         <form action="add_drink.php" method="post" class="p-2" enctype="multipart/form-data">
                           <div class="mb-3 mt-3">
                             <input type="text" class="form-control" name="nom_boisson" placeholder="Nom de la boisson" aria-label="drink" required>
                           </div>
                           <div class="mb-3 mt-3">
                             <div class="mb-3 mt-3">
                               <select class="form-select" name="type_boisson" aria-label="Default select example" required>
                                 <option selected>Type boisson...</option>
                                 <option value="bière">Bière</option>
                                 <option value="sucré">Sucré</option>
                                 <option value="liqueur">liqueur</option>
                               </select>
                             </div>
                           </div>
                           <div class="mb-3">
                             <label for="formFile" class="form-label">Image de la boisson</label>
                             <input class="form-control" type="file" name="image_boisson" id="formFile" required>
                           </div>
                           <div class="mb-3 center">
                             <input type="submit" name="ajouterBoisson" class="btn btn-success" value="Ajouter Boisson">
                           </div>
                         </form> 

                     <?php
                        global $pdo;
                        if(isset($_POST['ajouterBoisson'])){
                              $nom_boisson = $_POST['nom_boisson'];
                              $type_boisson = $_POST['type_boisson'];
                              $creer_par = 1;
                              
                              //charger l'image 
                              $image_name = $_FILES['image_boisson']['name'];
                              $image_tmp = $_FILES['image_boisson']['tmp_name'];
                              $image_folder = "drinks/";
                              $image_path = $image_folder.$image_name;

                              if(move_uploaded_file($image_tmp, $image_path)){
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
                           


                    ?>
                     </div>
                 </div>
            </div>
            <div class="col-sm-8 p-3 border-start">
              <form action="">
                <div class="row border p-2 bg-warning">
                      <div class="col-sm-8">
                          <h4 class="p-0">
                             BOISSONS DISPONIBLES
                          </h4> 
                      </div>
                      <div class="col-sm-4">
                        <input
                        class="form-control"
                        type="search"
                        placeholder="Search"
                        aria-label="Search"
                      />
                      </div>
                         
                </div>

                <!-- LES CARTES DES BOISSONS DISPONIBLES -->
                <div class="row me-2 cont-boiss-dispo">
                  
                <!--AFFICHER LES BOISSONS DISPONIBLES -->
                <?php
include_once 'TRAITEMENTS/connection.php';
// Connexion à la base de données
global $pdo;

// Requête pour récupérer toutes les boissons
$sql = "SELECT * FROM boisson";
$stmt = $pdo->prepare($sql);
$stmt->execute();

// Vérifier si des boissons sont disponibles
$boissons = $stmt->fetchAll(PDO::FETCH_ASSOC);

if ($boissons) {
    // Si des boissons existent, les afficher dans le format voulu
    echo '<div class="row">';

    foreach ($boissons as $boisson) {
        // Afficher chaque boisson avec une icône de corbeille
        echo '<div class="col-sm-3 p-2">';
        echo '  <div class="card border carte-biere">';
        echo '    <div class="card-body">';
        
        // Icône de corbeille en haut à gauche
        echo '      <div class="trash-icon-container">';
        echo '        <a href="add_drink.php?id_boisson=' . $boisson['id'] . '"><i class="bi bi-trash"></i></a>';
        echo '      </div>';
        echo '      <div class="trash-icon-container" style="margin-left: 68%">';
        echo '        <a href="add_drink.php?id_boisson=' . $boisson['id'] . '"><i class="bi bi-pen"></i></a>';
        echo '      </div>';
        
        echo '      <div class="checkbox check-icon">';
        echo '      </div>';
        echo '      <div>';
        echo '        <img src="' . htmlspecialchars($boisson['urlimg']) . '" alt="' . htmlspecialchars($boisson['nom_boisson']) . '" class="drink-image">';
        echo '        <div style="font-size:12px">' . htmlspecialchars($boisson['nom_boisson']) . '</div>';
        echo '      </div>';
        echo '    </div>';
        echo '  </div>';
        echo '</div>';
    }

    echo '</div>';
} else {
    echo "Aucune boisson trouvée.";
}
?>

<?php
      
      if(isset($_GET['id_boisson'])){
        $id_boisson = $_GET['id_boisson'];
        deleteBoisson($id_boisson);
      }

?>


                      
                          
                                     
                        
                        </div>
                   </div>
              </form>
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
