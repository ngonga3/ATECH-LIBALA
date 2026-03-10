<?php 
  session_start();
  $organisateur = $_SESSION['user_id'];
  $nom_org = $_SESSION['prenom'];
  include_once 'TRAITEMENTS/fonctions.php'; 
  ?>

<?php
// creerEvenement("KAYEMBE", "JULIA", "KAJIKA", "20/03/2025", "JOLIE CITE", '18:30:00', "Soiree Mariage", 250, 2, "LIB34AV922");

if (isset($_POST['AjouterEvenement'])) {
    $prenom_mari = $_POST['prenom_mari'];
    $prenom_femme = $_POST['prenom_femme'];
    $nom_couple = $_POST['nom_couple'];
    $date_mariage = $_POST['dateEven'];
    $lieu_mariage = $_POST['lieu_mariage'];
    $heure_mariage = $_POST['heure_debut'];
    $type_even = $_POST['type_evenement'];
    $nbre_invites = $_POST['nbre_invites'];

    // Il faut définir $organisateur ici s'il n'est pas déjà défini dans le script global
    // Exemple : $organisateur = $_SESSION['user_id']; ou autre logique d'identification
    $organisateur = $_SESSION['user_id'] ?? 1; // Valeur par défaut pour éviter une erreur

    $code = genererCodeEvenement(
        $prenom_mari, $prenom_femme, $nom_couple,
        $date_mariage, $lieu_mariage, $heure_mariage,
        $type_even, $nbre_invites, $organisateur
    );

    $evenement = siEvenementPlus($organisateur);

    // Vérification du type de retour pour éviter l’erreur de type
    if (is_array($evenement) && count($evenement) > 0) {
        echo '<div class="alert alert-danger">
                <strong>Erreur !</strong> Vous avez déjà un événement en cours.
              </div>';
    } else {
        creerEvenement(
            $prenom_mari, $prenom_femme, $nom_couple,
            $date_mariage, $lieu_mariage, $heure_mariage,
            $type_even, $nbre_invites, $organisateur, $code
        );
        echo '<div class="alert alert-success">
                <strong>Succès !</strong> Événement ajouté avec succès.
              </div>';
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
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

    <link rel="stylesheet" href="css/dataTables.bootstrap5.min.css" />
    <script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://unpkg.com/gijgo@1.9.14/js/gijgo.min.js" type="text/javascript"></script>
    <link href="https://unpkg.com/gijgo@1.9.14/css/gijgo.min.css" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="css/style.css" />
    <title>Atech Libala - Evenement</title>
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
         <!--
            <li>
              <div class="text-muted small fw-bold text-uppercase px-3 mb-3">
                GERER EVENEMENT
              </div> 
            </li>
-->
            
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
              <a href="organisateur.php" class="nav-link px-3 ">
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
              <a href="evenement.php" class="nav-link px-3 active">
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
                   <span class="me-2"></i></span>
                   <span>Invitation</span>
                </a>
            </li>
           
          </ul>
        </nav>
      </div>
    </div>
    <!-- offcanvas -->
 <main class="mt-5 p-4 animate__animated animate__fadeIn">
  <div class="container">
    <div class="row g-4">
      
      <!-- CONTENU PRINCIPAL -->
      <div class="col-lg-8">

        <!-- HEADER TABLEAU DE BORD -->
        <div class="d-flex justify-content-between align-items-center bg-gold p-3 rounded shadow-sm mb-3">
          <h4 class="m-0">Tableau de bord</h4>
          <button class="btn btn-success"
                  type="button" data-bs-toggle="offcanvas" 
                  data-bs-target="#ajouterEvenement" 
                  aria-controls="offcanvasRight">+ Événement
          </button>
        </div>

       <!-- CARTES D'INFORMATIONS -->
<div class="row g-3 mb-4">
  <div class="col-md-3">
    <div class="dashboard-card total-card border-primary shadow p-3 bg-body rounded text-center">
      <h5>Invités</h5>
      <div class="big-number">
        <?php
        /*
          $invites = nombreInvites($organisateur);
          $total_invites = (count($invites) > 0) ? $invites[0]['nbre_invite'] : "0";
           <?php $total = sommeInvites($organisateur); ?>
            <h5 class="pt-2">Total : <?= htmlspecialchars($total['total_invites'] ?? 0); ?></h5>
          */
            $total_invites = sommeInvites($organisateur);
            $total_invites = htmlspecialchars($total_invites['total_invites'] ?? 0);  
        ?>
        <span class="counter" data-target="<?= $total_invites ?>">0</span>
      </div>
    </div>
  </div>

  <?php
    $total_confirmer = compterInvitesConfirmer($organisateur);
    $nbre_confirmer = (count($total_confirmer) > 0) ? $total_confirmer['nbre_invite_confirmer'] : "0";
    $reste_confirmer = $total_invites - $nbre_confirmer;
  ?>

  <div class="col-md-3">
    <div class="dashboard-card border-danger shadow p-3 bg-body rounded text-center">
      <h5>Reste</h5>
      <div class="big-number">
        <span class="counter" data-target="<?= $reste_confirmer ?>">0</span>
      </div>
    </div>
  </div>

  <div class="col-md-3">
    <div class="dashboard-card border-success shadow p-3 bg-body rounded text-center">
      <h5>Confirmé</h5>
      <div class="big-number">
        <span class="counter" data-target="<?= $nbre_confirmer ?>">0</span>
      </div>
    </div>
  </div>

  <div class="col-md-3">
    <div class="dashboard-card border-warning shadow p-3 bg-body rounded text-center">
      <h5>Choix</h5>
      <div class="big-number">
        <?php
          $choix = compterChoixBoissonEvenement($organisateur);
          $nbre_choix = (count($choix) > 0) ? $choix['nbre_choix'] : "0";
        ?>
        <span class="counter" data-target="<?= $nbre_choix ?>">0</span>
      </div>
    </div>
  </div>
</div>


        <!-- TABLE EVENEMENTS -->
        <div class="mb-4">
          <h4 class="mb-3">Votre Événement</h4>
          <div class="table-responsive">
            <table class="table table-bordered event-table">
              <thead class="table-light">
                <tr>
                  <th>#</th>
                  <th>Mari</th>
                  <th>Femme</th>
                  <th>Date</th>
                  <th>Lieu</th>
                  <th>H:D</th>
                  <th>Code</th>
                  <th colspan="2">Action</th>
                </tr>
              </thead>
              <tbody class="table-group-divider table-sm">
                <?php
                  $evenements = readEvenement($organisateur);
                  if(count($evenements) > 0) {
                      $compteur = 1;
                      foreach ($evenements as $evenement) {
                          echo "<tr>";
                          echo "<td>{$compteur}</td>";
                          echo "<td>{$evenement['prenom_mari']}</td>";
                          echo "<td>{$evenement['prenom_femme']}</td>";
                          echo "<td>{$evenement['date_mariage']}</td>";
                          echo "<td>{$evenement['lieu_mariage']}</td>";
                          echo "<td>{$evenement['heure_debut']}</td>";
                          echo "<td>{$evenement['code_even']}</td>";
                          echo "<td><a href='evenement.php?idEvenMod={$evenement['id']}' class='bi bi-pen'></a></td>";
                          echo "<td><a href='evenement.php?idEvenSup={$evenement['id']}' class='bi bi-trash text-danger' onclick=\"return confirm('Êtes-vous sûr ?');\"></a></td>";
                          echo "</tr>";
                          $compteur++;
                      }
                  } else {
                      echo "<tr class='text-center'><td colspan='9'>Aucun événement disponible</td></tr>";
                  }
                ?>
              </tbody>
            </table>
          </div>
        </div>

      </div>

      <!-- BOISSONS -->
      <div class="col-lg-4 border-start ps-lg-4">

        <div class="bg-light rounded p-3 shadow-sm mb-3">
          <h5 class="mb-0">QUOTATION BOISSONS</h5>
        </div>

        <?php
          $sql = "SELECT nom_boisson, urlimg, boisson_evenement.id
                  FROM boisson 
                  INNER JOIN boisson_evenement 
                  ON boisson.id = boisson_evenement.id_boisson
                  WHERE boisson_evenement.creer_par = $organisateur";
          $stmt = $pdo->prepare($sql);
          $stmt->execute();
          $boissons = $stmt->fetchAll(PDO::FETCH_ASSOC);

          if ($boissons) {
            echo '<div class="table-responsive" style="max-height: 300px; overflow-y: auto;">';
            echo '<table class="table table-sm table-striped align-middle">';
            echo '<thead><tr><th>#</th><th>Image</th><th>Boisson</th><th>Nbre</th></tr></thead>';
            echo '<tbody>';
            $compte = 1;
            foreach ($boissons as $boisson) {
              $boissonId = $boisson['id'];
              $compteboisson = compterChoixBoisson($boissonId, $organisateur);
              echo '<tr>';
              echo "<td>{$compte}</td>";
              echo '<td>';
              echo !empty($boisson['urlimg']) 
                  ? '<img src="' . htmlspecialchars($boisson['urlimg']) . '" alt="Image" style="height: 30px;align-self: center">'
                  : 'N/A';
              echo '</td>';
              echo "<td>" . htmlspecialchars($boisson['nom_boisson']) . "</td>";
              echo "<td>" . htmlspecialchars($compteboisson['nombre_de_choix']) . '/' .$total_invites ?? 0 . "</td>";
              echo '</tr>';
              $compte++;
            }
            echo '</tbody></table></div>';
          } else {
            echo "<div class='alert alert-danger'>Aucune boisson trouvée</div>";
          }
        ?>
        <br>
        <form method="POST" action="facture.php">
           <input type="number" name="nbre_tour" value="" class="form-control" placeholder="Entrez le nombre de tour"> 
           <button type="submit" name="creerBoisson" class="btn btn-success w-100 mt-3">Valider</button>
        </form>
      </div>

    </div>
  </div>
</main>
    <script>
        $('#datepicker').datepicker({
            uiLibrary: 'bootstrap5'
        });
    </script>
    <!-- Modal -->
    <div class="offcanvas offcanvas-end" tabindex="-1" id="ajouterEvenement" aria-labelledby="offcanvasRightLabel">
        <div class="offcanvas-header bg-warning">
          <h5 class="offcanvas-title" id="offcanvasRightLabel">Créer Evenement</h5>
          <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">
        <form action="" method="POST">
                <!--<label for="prenom_mari" class="form-label">Prénom Mari</label>-->
                <input name="prenom_mari" type="text" class="form-control" id="prenom_mari" placeholder="Prénom du mari" required>
                <label for="prenom_femme" class="form-label">Prénom Femme</label>
                <input name="prenom_femme" type="text" class="form-control" id="prenom_femme" placeholder="Prénom de la femme" required>

                <label for="nom_couple" class="form-label">Nom du Couple</label>
                <input name="nom_couple" type="text" class="form-control" id="nom_couple" placeholder="Nom du couple" required>

                <label for="dateEven" class="form-label">Date du Mariage</label>
                <input name="dateEven" type="date" class="form-control" id="dateEven" required>

                <label for="lieu_mariage" class="form-label">Lieu du Mariage</label>
                <input name="lieu_mariage" type="text" class="form-control" id="lieu_mariage" placeholder="Lieu du mariage" required>

                <label for="heure_debut" class="form-label">Heure de Début</label>
                <input type="text" id="heure_debut" name="heure_debut" maxlength="5" class="form-control" placeholder="Ex: 18:30" required>

                <label for="type_evenement" class="form-label">Type d'Événement</label>
                <select class="form-select mt-3" name="type_evenement" id="type_evenement" required>
                    <option value="" selected disabled>Choisissez un type d'événement...</option>
                    <option value="soirée mariage">Soirée Mariage</option>
                    <option value="mariage coutumier">Mariage Coutumier</option>
                    <option value="autres">Autres</option>
                </select>

                <label for="nbinvites" class="form-label">Nombre d'Invités</label>
                <input name="nbre_invites" type="number" class="form-control" id="nbinvites" required>

                <br>
                <div>
                    <button type="submit" class="btn btn-success" name="AjouterEvenement">Créer Événement</button>
                </div>
           </form>

        </div>
      </div>

      <script>
        document.addEventListener("DOMContentLoaded", () => {
          const counters = document.querySelectorAll(".counter");

          counters.forEach(counter => {
            const updateCount = () => {
              const target = +counter.getAttribute("data-target");
              const count = +counter.innerText;
              const increment = Math.ceil(target / 100); // Plus petit nombre = animation plus lente

              if (count < target) {
                counter.innerText = Math.min(count + increment, target);
                requestAnimationFrame(updateCount);
              } else {
                counter.innerText = target; // assure la fin exacte
              }
            };

            updateCount();
          });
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
