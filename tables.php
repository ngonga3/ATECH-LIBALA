<?php
      session_start();
      include_once 'TRAITEMENTS/fonctions.php';

      // Vérifie que l'utilisateur est bien connecté
      if (!isset($_SESSION['user_id']) || !isset($_SESSION['prenom'])) {
          header('Location: login.php');
          exit();
      }

      $organisateur = $_SESSION['user_id'];
      $nom_org = $_SESSION['prenom'];

      // Vérifie si le formulaire a été soumis
      if (isset($_POST['ajouterTable'])) {
          $nom_table = trim($_POST['nom_table']);
          $nb_place = $_POST['nb_place'];

          $totalInvites = nombreInvites($organisateur);
          $remplissage = remplissageTable($organisateur);
          
          $place_restant = $totalInvites[0]['nbre_invite'] - $remplissage[0]['place_occupe'];

          if($nb_place > $place_restant){
              echo "<script>alert('Il n\'y a plus assez de place il reste $place_restant places.'); window.location.href='tables.php';</script>";
              exit();
          }
          if($nb_place <= $place_restant){
               if (!siTableExiste($nom_table, $organisateur)) {
                  creerTable($nom_table, $nb_place, $organisateur);
              } else {
                  echo "<script>alert('La table existe deja.'); window.location.href='tables.php';</script>";
                  exit();
              }
            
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
    <title>Atech Libala - Tables</title>
    <style>
        .table-card.selected {
          border: 2px solid #0cbd0cff;
          background-color: rgba(181, 141, 7, 0.82); /* Optionnel : fond doré clair */
          border-radius: 8px;
          transition: 0.3s ease;
      }
        tr.selected {
          background-color: rgba(181, 141, 7, 0.82); /* doré clair */
          font-weight: bold;
          transition: 0.3s ease;
          color : #fff;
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
                id="searchTableInput"
                class="form-control bg-white"
                type="search"
                placeholder="Chercher la table..."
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
              <a href="evenement.php" class="nav-link px-3">
                <span class="me-2"><i class="bi bi-table"></i></span>
                <span>Evenement</span>
              </a>
            </li>
            <li>
              <a href="tables.php" class="nav-link px-3 active">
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
                <span class="me-2"><i class="bi bi-cup-straw"></i></span>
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
            <!-- COLONNE : Tables -->
            <div class="col-md-4 p-3 border-end">
                <!-- En-tête Tables -->
                <div class="row border p-2 bg-gold align-items-center">
                    <div class="col-6">
                        <h5 class="mb-0">
                            TABLES :<?= htmlspecialchars(compterTables($organisateur)['nb_tables'] ?? 0); ?>
                        </h5>
                    </div>
                    <div class="col-6 text-end">
                        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addTableModal">
                            + Ajout Table
                        </button>
                    </div>
                </div>
                <!-- Liste des Tables -->
                <div class="row cont-boiss-dispo me-2">
                    <div class="col-12" id="tablesContainer">
                       <?php
                          $tables = afficherTables($organisateur);
                          $idTableActive = $_GET['id_table'] ?? null;

                          if ($tables) {
                              foreach ($tables as $table) {
                                  $nbreInviteTables = compterInvitesTable($table['id'], $organisateur);
                                  $nbreInviteTable = htmlspecialchars($nbreInviteTables['nb_invites'] ?? 0);
                                  $moitier = $table['nbre_place'] / 2;
                                  $isActive = ($idTableActive == $table['id']) ? " selected" : "";

                                  echo '<div class="table-card mb-2' . $isActive . '">';
                                  echo '<div class="table-status">';
                                  if ($nbreInviteTable <= $moitier) {
                                      echo '<span class="table-indicator-green"></span>';
                                  } elseif ($nbreInviteTable < $table['nbre_place']) {
                                      echo '<span class="table-indicator-jaune"></span>';
                                  } else {
                                      echo '<span class="table-indicator-rouge" style="background-color: #FF0000;"></span>';
                                  }
                                  echo '<a href="tables.php?id_table=' . $table['id'] . '" class="text-white text-decoration-none">';
                                  echo $table['nom_table'];
                                  echo '</a></div>';
                                  echo '<div class="d-flex align-items-center justify-content-between">';
                                  echo '<span class="capacity-info me-2">' . $nbreInviteTable . '/' . $table['nbre_place'] . '</span>';
                                  // bouton avec attributs data-* pour transmettre les infos à la modale
                                  echo '<button class="edit-button" 
                                          data-bs-toggle="modal" 
                                          data-bs-target="#modifyTable" 
                                          data-id="' . $table['id'] . '" 
                                          data-nom="' . htmlspecialchars($table['nom_table']) . '" 
                                          data-places="' . $table['nbre_place'] . '">
                                          <i class="bi bi-pen"></i>
                                        </button>';
                                  echo '</div>';
                                  echo '</div>';
                              }
                          } else {
                              echo '<div class="alert alert-danger"><strong>Aucune table disponible</strong></div>';
                          }
                          ?>
                          
                    </div>
                </div>
            </div>
            <!-- COLONNE : Invités -->
            <div class="col-md-6 p-3 border-end">
                <!-- En-tête Invités -->
                <div class="row border p-3 bg-gold mb-2">
                    <div class="col-12 contener-invite-table">
                        <h5 class="mb-0">
                            INVITES :
                            <?= isset($_GET['id_table']) ? htmlspecialchars(compterInvitesTable($_GET['id_table'], $organisateur)['nb_invites'] ?? 0) : '' ?>
                        </h5>
                    </div>
                </div>
                <!-- Table des invités -->
                <div class="row cont-boiss-dispo">
                    <div class="col-12">
                        <div class="table-responsive conteneur-list-table sc">
                            <table class="table table-hover table-striped">
                                <thead>
                                    <tr>
                                        <th>Etat</th>
                                        <th>DESIG</th>
                                        <th>NOM</th>
                                        <th>PRENOM</th>
                                        <th>NBR</th>
                                        <th>TEL</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                      if (isset($_GET['id_table'])) {
                                          $id_table = $_GET['id_table'];
                                          $id_invite_active = $_GET['id_invite'] ?? null; // invité sélectionné
                                          $invites = afficherInvitesTable($id_table, $organisateur);
                                          $compte = 1;
                                          if (count($invites) > 0) {
                                              foreach ($invites as $invite) {
                                                  // Ajouter une classe "selected" si c'est l'invité cliqué
                                                  $isActive = ($id_invite_active == $invite['id']) ? " selected" : "";
                                                  echo "<tr class='$isActive'>";
                                                  // Détermination de la couleur selon la confirmation
                                                  $couleur = ($invite['confirmer'] >= 1) ? 'green' : 'red';
                                                  echo "<td><span style='display:inline-block; width:15px; height:15px; border-radius:50%; background-color:{$couleur};'></span></td>";
                                                  echo "<td>{$invite['appellation']}</td>";
                                                  echo "<td><a href='tables.php?id_table={$id_table}&id_invite={$invite['id']}'>{$invite['nom']}</a></td>";
                                                  echo "<td>{$invite['prenom']}</td>";
                                                  echo "<td>{$invite['nb_reel']}</td>";
                                                  echo "<td>{$invite['telephone']}</td>";
                                                  echo "</tr>";
                                                  $compte++;
                                              }
                                          } else {
                                              echo "<tr><td colspan='6' class='text-center'>Aucune affectation...</td></tr>";
                                          }
                                      }
                                      ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <!-- COLONNE : Choix des boissons -->
            <div class="col-md-2 p-3">
                <!-- En-tête Choix -->
                <div class="row border p-3 bg-gold mb-3">
                    <div class="col-12">
                        <h5 class="mb-0">
                            CHOIX :
                            <?= isset($_GET['id_table']) ? htmlspecialchars(compterChoixTable($_GET['id_table'], $organisateur)['nb_choix'] ?? 0) : '' ?>
                        </h5>
                    </div>
                </div>
                <!-- Liste des boissons choisies -->
                <div class="row cont-boiss-dispo">
                    <div class="col-12">
                        <?php
                          if (isset($_GET['id_table']) && isset($_GET['id_invite'])) {
                              // Affichage des boissons d’un seul invité
                              $id_table = (int)$_GET['id_table'];
                              $id_invite = (int)$_GET['id_invite'];
                              $boissons_invite = afficherChoixBoissonsTableInvite($id_table, $organisateur, $id_invite);
                              echo '<div class="table-responsive conteneur-list-table">';
                              echo '<table class="table table-striped table-hover">';
                              echo '<thead><tr><th>Boisson</th><th>Nombre</th></tr></thead><tbody>';
                              if (!empty($boissons_invite)) {
                                  foreach ($boissons_invite as $boisson) {
                                      echo "<tr><td>{$boisson['nom_boisson']}</td><td>{$boisson['nombre_de_choix']}</td></tr>";
                                  }
                              } else {
                                  echo "<tr><td colspan='2' class='text-center'>Aucun choix pour cet invité.</td></tr>";
                              }
                              echo '</tbody></table></div>';
                          } elseif (isset($_GET['id_table'])) {
                              // Affichage des boissons de tous les invités de la table
                              $id_table = (int)$_GET['id_table'];
                              $boissons_table = afficherChoixBoissonsTable($id_table, $organisateur);
                              echo '<div class="table-responsive conteneur-list-table">';
                              echo '<table class="table table-striped table-hover">';
                              echo '<thead><tr><th>Boisson</th><th>Nombre</th></tr></thead><tbody>';
                              if (!empty($boissons_table)) {
                                  foreach ($boissons_table as $boisson) {
                                      echo "<tr><td>{$boisson['nom_boisson']}</td><td>{$boisson['nombre_de_choix']}</td></tr>";
                                  }
                              } else {
                                  echo "<tr><td colspan='2' class='text-center'>Aucun choix enregistré pour cette table.</td></tr>";
                              }
                              echo '</tbody></table></div>';
                          }
                          ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
   </main>

                         <!-- Fenêtre modale Bootstrap -->
                          <div class="modal fade" id="modifyTable" tabindex="-1" aria-labelledby="modifyTableLabel" aria-hidden="true">
                            <div class="modal-dialog">
                              <div class="modal-content"> <!-- modal-content doit envelopper le form -->
                                <form method="post" action="modifier_table.php"> <!-- formulaire à l'intérieur -->
                                  <div class="modal-header">
                                    <h5 class="modal-title" id="modifyTableLabel">Modifier la table</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                                  </div>
                                  <div class="modal-body">
                                    <input type="hidden" name="id_table" id="id_table">
                                    <div class="mb-3">
                                      <label for="nom_table" class="form-label">Nom de la table</label>
                                      <input type="text" class="form-control" name="nom_table" id="nom_table" required>
                                    </div>
                                    <div class="mb-3">
                                      <label for="nbre_place" class="form-label">Nombre de places</label>
                                      <input type="number" class="form-control" name="nbre_place" id="nbre_place" min="1" required>
                                    </div>
                                  </div>
                                  <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                                    <button type="submit" class="btn btn-primary">Enregistrer</button>
                                  </div>
                                </form>
                              </div>
                            </div>
                          </div>


                          <!-- Script pour injecter les données de la table dans la modale -->
                          <script>
                          document.addEventListener('DOMContentLoaded', function () {
                            var modifyModal = document.getElementById('modifyTable');
                            modifyModal.addEventListener('show.bs.modal', function (event) {
                              var button = event.relatedTarget;
                              var id = button.getAttribute('data-id');
                              var nom = button.getAttribute('data-nom');
                              var places = button.getAttribute('data-places');

                              // Injecter les valeurs dans le formulaire
                              document.getElementById('id_table').value = id;
                              document.getElementById('nom_table').value = nom;
                              document.getElementById('nbre_place').value = places;
                            });
                          });
                          </script>
<!-- Add Table Modal -->
<div class="modal fade" id="addTableModal" tabindex="-1">
      <div class="modal-dialog">
          <div class="modal-content">
              <div class="modal-header">
                  <h5 class="modal-title">AJOUTER TABLE</h5>
                  <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
              </div>
              <form action="tables.php" method="POST">
                <div class="modal-body">
                        <div class="mb-3">
                            <input type="text" class="form-control" name="nom_table" placeholder="Nom de la table">
                        </div> 
                        <div class="mb-3">
                            <input type="number" class="form-control" name="nb_place" placeholder="Nombre invités">
                        </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" name="ajouterTable" class="btn btn-success">Confirmer</button>
                </div>
              </form>
          </div>
      </div>
  </div>
    <script src="./js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@3.0.2/dist/chart.min.js"></script>
    <script src="./js/jquery-3.5.1.js"></script>
    <script src="./js/jquery.dataTables.min.js"></script>
    <script src="./js/dataTables.bootstrap5.min.js"></script>
    <script src="./js/script.js"></script>
    <!-- le focus de la table selectionnée -->
 <script>
      document.addEventListener("DOMContentLoaded", function () {
          // --- FOCUS SUR LA TABLE SELECTIONNEE ---
          const selectedTable = document.querySelector(".table-card.selected");
          if (selectedTable) {
              selectedTable.scrollIntoView({
                  behavior: "smooth",
                  block: "center"
              });
              // petit effet visuel
              selectedTable.style.boxShadow = "0 0 15px gold";
              setTimeout(() => {
                  selectedTable.style.boxShadow = "";
              }, 1500);
          }
          // --- FOCUS SUR L'INVITE SELECTIONNE ---
          const selectedInvite = document.querySelector("tr.selected");
          if (selectedInvite) {
              selectedInvite.scrollIntoView({
                  behavior: "smooth",
                  block: "center"
              });
              // petit effet visuel
              selectedInvite.style.boxShadow = "0 0 15px gold";
              setTimeout(() => {
                  selectedInvite.style.boxShadow = "";
              }, 1500);
          }
      });
</script>

<!-- Zone des toasts -->
<div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 1100;">
  <?php if (isset($_SESSION['success'])): ?>
    <div class="toast align-items-center text-bg-success border-0 show bg-success text-white" role="alert" aria-live="assertive" aria-atomic="true">
      <div class="d-flex">
        <div class="toast-body">
          <?= $_SESSION['success']; ?>
        </div>
        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Fermer"></button>
      </div>
    </div>
    <?php unset($_SESSION['success']); ?>
  <?php endif; ?>

  <?php if (isset($_SESSION['error'])): ?>
    <div class="toast align-items-center text-bg-danger border-0 show" role="alert" aria-live="assertive" aria-atomic="true">
      <div class="d-flex">
        <div class="toast-body">
          <?= $_SESSION['error']; ?>
        </div>
        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Fermer"></button>
      </div>
    </div>
    <?php unset($_SESSION['error']); ?>
  <?php endif; ?>
</div>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    var toastElList = [].slice.call(document.querySelectorAll('.toast'))
    toastElList.map(function (toastEl) {
      var toast = new bootstrap.Toast(toastEl, { delay: 3000 }) // disparition après 3s
      toast.show()
    })
  })
</script>
<!-- Script de recherche dynamique -->
<script>
document.addEventListener("DOMContentLoaded", function () {
    const searchInput = document.getElementById("searchTableInput");
    const tableCards = document.querySelectorAll("#tablesContainer .table-card");

    searchInput.addEventListener("input", function () {
        const searchValue = this.value.toLowerCase().trim();

        tableCards.forEach(function (card) {
            // Récupère le texte de la table (nom seulement ou tout le contenu)
            const tableName = card.querySelector("a.text-white").textContent.toLowerCase();

            // Affiche si ça correspond, sinon masque
            if (tableName.includes(searchValue)) {
                card.style.display = "";
            } else {
                card.style.display = "none";
            }
        });
    });
});
</script>

  </body>
</html>
