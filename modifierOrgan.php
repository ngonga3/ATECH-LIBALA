<?php 
//connection  a la base de donnees
include_once 'TRAITEMENTS/fonctions.php';
$id_organisateur = $_GET['id'];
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
    <title>Libala_Mariage system Management</title>
  </head>
  <body style="background-color: rgb(225, 226, 229);">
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
                    <a href="index.html" class="nav-link px-3">
                      <span class="me-2"
                        ><i class="las la-ring"></i></span>
                      <span>Mariages</span>
                    </a>
                  </li>
                </ul>
              </div>
            </li>
  
            <li>
              <a href="add_drink.html" class="nav-link px-3">
                <span class="me-2"><i class="bi bi-cup-straw"></i></span>
                <span>Boissons</span>
              </a>
            </li>
            <li>
              <a href="organisateur.php" class="nav-link px-3 active">
                <span class="me-2"><i class="bi bi-person-fill"></i></span>
                <span>Organisateur</span>
              </a>
            </li>
          </ul>
        </nav>
      </div>
    </div>

    <!-- offcanvas -->
 
    <main class="mt-5 ">
                           <?php

                               //select all data from table
                               global $pdo;
                               $stmt = $pdo->prepare("SELECT * FROM organisateur WHERE id = '$id_organisateur'");
                               $stmt->execute();
                               $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
                               foreach($result as $row) {
                                   $id = $row['id'];
                                   $nom_org = $row['nom'];
                                   $prenom_org = $row['prenom'];
                                   $username_org = $row['username'];
                                   $mtpass_org = $row['mtpass'];
                                   $telephone_org = $row['telephone'];
                               }
                            ?>
        <div class="container">
                        <div class="row">
                            <div class="col-md-12 d-flex justify-content-center pt-4">
                            <form style="background-color: white; width:60%;" class="border p-4 rounded-3" action="modifierOrgan.php" method="POST">
                                <h2 class="text-center">Modifier un Organisateur</h2><hr>
                                <input type="hidden" name="id_organisateur" value="<?php $id ?>">
                                <input type="text" name="nom_org" class="form-control mb-4" value="<?php echo $nom_org ?>" id="nomOrganisateur" placeholder="Entrez le nom de l'organisateur" required> 
                                <input type="text" name="prenom_org" class="form-control mb-4" value="<?php echo $prenom_org ?>" id="prenomOrganisateur" placeholder="Entrez le prénom de l'organisateur" required>
                                <input type="text" name="username_org" class="form-control mb-4" value="<?php echo $username_org ?>" id="username" placeholder="Entrez le nom d'utilisateur" required>
                                <input type="text" name="mtpass_org" class="form-control mb-4" value="<?php echo $mtpass_org ?>" id="motpass" placeholder="Entrez votre mot de passe" required>
                                <div class="input-group flex-nowrap mt-4">
                                  <span class="input-group-text" id="addon-wrapping">+243</span>
                                  <input type="text" name="telephone_org" class="form-control" value="<?php echo $telephone_org ?>" placeholder="970001111" aria-label="telephone" aria-describedby="addon-wrapping" maxlength="9">
                                </div>
                                <div class="d-flex justify-content-center mt-4">
                                    <button type="submit" class="btn btn-success" name="modifier_organ">Modifier Organisateur</button>
                                </div>
                          
                           </form>

                          


                      </div>
                </div>
                                
                  

                </div>

            </div>
        </div>
    </main>
 
    <!-- le code pour la modification des données-->
     <?php
     
             $admin = 1;
              if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['modifier_organ'])){  
                //recuperation des données du formulaire
                  $nom_org = $_POST['nom_org'];
                  $prenom_org = $_POST['prenom_org'];
                  $username_org = $_POST['username_org'];
                  $mtpass_org = $_POST['mtpass_org'];
                  $telephone_org = $_POST['telephone_org'];
                  $creer = 3;
                  
                  
                  if(updateOrganisateur($id_organisateur, $nom_org, $prenom_org, $username_org, $mtpass_org, $telephone_org, $creer)){
                    echo "<script>alert('Organisateur modifié avec succès')</script>";
                    header('Location:organisateur.php');
                    }else{
                    echo "<script>alert('Erreur lors de la modification de l'organisateur')</script>";
                    }
              }
                  

      ?>
    <script src="./js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@3.0.2/dist/chart.min.js"></script>
    <script src="./js/jquery-3.5.1.js"></script>
    <script src="./js/jquery.dataTables.min.js"></script>
    <script src="./js/dataTables.bootstrap5.min.js"></script>
    <script src="./js/script.js"></script>
  </body>
</html>

