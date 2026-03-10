<?php
    session_start();
    $organisateur = $_SESSION['user_id'];
    $nom_org = $_SESSION['prenom'];
    include_once 'TRAITEMENTS/fonctions.php'; 
   $nbreInviteTable = 0;
   $sommeInvites = 0;
               
                  if(isset($_POST['ajouterInvite'])){
                      $nom_invite = $_POST['nom_invite'];
                      $prenom_invite = $_POST['prenom_invite'];
                      $appellation = $_POST['appellation'];
                      $telephone = $_POST['telephone'];
                      $nb_reel = $_POST['nb_reel'];
                      $table = $_POST['table'];

                      $sommeInvites = sommeInvitesTable($table, $organisateur);
                      $nbreInviteTables = nombrePlaceTable($table, $organisateur);

                      $nbreInviteTable = htmlspecialchars($nbreInviteTables['nbre_place'] ?? 0);
                      $sommeInvites = htmlspecialchars($sommeInvites['total_invites'] ?? 0);

                      if($sommeInvites + $nb_reel > $nbreInviteTable){
                          echo "<script>alert('La table n'a pas assez des places !!!')</script>";
                          echo "<script>windows.location.href='invites.php'</script>";
                          exit();

                      }
                      if(ajouterInvite($nom_invite, $prenom_invite, $appellation, $telephone, $nb_reel, $table, $organisateur)){
                          echo "<script>alert('Invité ajouté avec succès !')</script>";
                          echo "<script>window.location.href = 'loader.html?redirect=invites.php';</script>";
                          exit();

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
    <title>Atech Libala - Invites</title>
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
                id="searchInput"
                class="form-control bg-white"
                type="search"
                placeholder="Chercher invité..."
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
              <a href="invites.php" class="nav-link px-3 active">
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
      <!-- INVITÉS EVENEMENT -->
      <div class="col-md-8 p-3 border-start">
        <div class="row border p-2 bg-gold mb-3 align-items-center">
          <div class="col-md-6">
            <h4 class="p-0">INVITES EVENEMENT</h4>
          </div>
          <div class="col-md-3">
            <?php $total = sommeInvites($organisateur); ?>
            <h5 class="pt-2">Total : <?= htmlspecialchars($total['total_invites'] ?? 0); ?></h5>
          </div>
          <div class="col-md-3 text-end">
            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#ajouterInvites">+ Invites</button>
          </div>
        </div>

        <!-- TABLE INVITÉS -->
        <div class="row cont-boiss-dispo border-bottom">
          <div class="col-12">
            <div class="table-responsive">
              <table class="table table-striped table-hover">
                  <thead>
                    <tr>
                      <th>État</th>
                      <th>DESIG</th>
                      <th>NOM</th>
                      <th>PRÉNOM</th>
                      <th>TABLE</th>
                      <th>NBR</th>
                      <th>TÉLÉPHONE</th>
                      <th colspan="2">Action</th>
                    </tr>
                    
                  </thead>
                  <tbody>
                    <?php
                    $invites = selectionnerInvites($organisateur);
                    if ($invites > 0) {
                      foreach ($invites as $invite) {
                          echo "<tr>";

                          // Détermination de la couleur selon la confirmation
                          $couleur = ($invite['confirmer'] >= 1) ? 'green' : 'red';
                          echo "<td><span style='display:inline-block; width:15px; height:15px; border-radius:50%; background-color:{$couleur};'></span></td>";

                          echo "<td>{$invite['appellation']}</td>";
                          echo "<td>{$invite['nom']}</td>";
                          echo "<td>{$invite['prenom']}</td>";
                          echo "<td>{$invite['nom_table']}</td>";
                          echo "<td>{$invite['nb_reel']}</td>";
                          echo "<td>{$invite['telephone']}</td>";

                          echo "<td><center>
                                  <a href='invites.php?identifiant_Invite={$invite['id']}' class='text-danger' 
                                    onclick='return confirm(\"Êtes-vous sûr de vouloir supprimer cet invité ?\");'>
                                    <i class='bi bi-trash'></i>
                                  </a>
                                </center></td>";

                          // Bouton d'édition
                          echo "<td><center>
                                  <button class='btn btn-sm btn-outline-primary edit-invite' 
                                      data-bs-toggle='modal' 
                                      data-bs-target='#modifyInvite' 
                                      data-id='{$invite['id']}'
                                      data-appellation='{$invite['appellation']}'
                                      data-nom='{$invite['nom']}'
                                      data-prenom='{$invite['prenom']}'
                                      data-id_table='{$invite['id_table']}'
                                      data-nbreel='{$invite['nb_reel']}'
                                      data-telephone='{$invite['telephone']}'>
                                      <i class='bi bi-pen'></i>
                                  </button>
                                </center></td>";

                          echo "</tr>";
                      }

                    } else {
                      echo "<tr><td colspan='8'><div class='alert alert-danger'>Aucun invité trouvé</div></td></tr>";
                    }

                    if (isset($_GET['identifiant_Invite'])) {
                      supprimerInvite($_GET['identifiant_Invite']);
                    }
                    ?>
           </tbody>
         </table>
            </div>
          </div>
        </div>
      </div>

      <!-- TABLES -->
      <div class="col-md-4 p-3">
        <div class="row border p-2  bg-gold mb-2">
          <div class="col-12">
            <h5 class="p-1">TABLES : <?= htmlspecialchars(compterTables($organisateur)['nb_tables'] ?? 0); ?></h5>
          </div>
        </div>

        <div class="row cont-boiss-dispo">
          <div class="col-12">
            <div class="table-responsive">
              <?php
              $tables = afficherTables($organisateur);
              if ($tables) {
                foreach ($tables as $table) {
                  $nbreInviteTables = compterInvitesTable($table['id'], $organisateur);
                  $nbreInviteTable = htmlspecialchars($nbreInviteTables['nb_invites'] ?? 0);
                  $moitier = $table['nbre_place'] / 2;

                  echo '<div class="table-card mb-2">';
                  echo '<div class="table-status">';
                  if ($nbreInviteTable <= $moitier) {
                    echo '<span class="" id="table-indicator-blink1"></span>';
                  } elseif ($nbreInviteTable > $moitier && $nbreInviteTable < $table['nbre_place']) {
                    echo '<span class="table-indicator-jaune" style="background-color:rgb(255, 200, 0);"></span>';
                  } else {
                    echo '<span class="table-indicator-rouge" style="background-color: #FF0000;"></span>';
                  }
                  echo '<a href="tables.php" style="text-decoration: none; color: white;"><span>' . $table['nom_table'] . '</span></a>';
                  echo '</div>';
                  echo '<div class="d-flex align-items-center">';
                  echo '<span class="capacity-info me-3">' . $nbreInviteTable . '/' . $table['nbre_place'] . '</span>';
                  echo '<button class="edit-button"></button>';
                  echo '</div>';
                  echo '</div>';
                }
              } else {
                echo '<p class="alert alert-danger">Aucune table disponible.</p>';
              }
              ?>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>

<!-- Editer invité Modale -->
<div class="modal fade" id="modifyInvite" tabindex="-1">
  <div class="modal-dialog modal-dialog-scrollable">
    <div class="modal-content bg-white">
      <div class="modal-header bg-warning text-dark">
        <h5 class="modal-title">MODIFIER INVITE</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <form action="modifier_invites.php" method="POST">
        <div class="modal-body">
          <input type="hidden" name="id_invite" id="id_invite">
          <div class="mb-3">
            <input type="text" class="form-control" name="nom" id="nom" placeholder="Nom de l'Invité" required>
          </div>
          <div class="mb-3">
            <input type="text" class="form-control" name="prenom" id="prenom" placeholder="Prénom invité" required>
          </div>
          <?php
            $tables = afficherTables($organisateur);
          ?>
          <div class="mb-3">
            <select class="form-select" name="id_table" id="id_table" required>
                <option value="">Sélectionner une table...</option>
                <?php foreach ($tables as $table) { ?>
                    <option value="<?= $table['id']; ?>"><?= htmlspecialchars($table['nom_table']); ?></option>
                <?php } ?>
            </select>

          </div>

          <div class="mb-3">
            <select class="form-select" name="appellation" id="appellation" aria-label="Default select example" required>
              <option selected>Vous êtes...</option>
              <option value="Mr">Mr</option>
              <option value="Mme">Mme</option>
              <option value="Mlle">Mlle</option>
              <option value="Couple">Couple</option>
              <option value="Famille">Famille</option>
            </select>
          </div>

          <div class="mb-3">
            <div class="input-group flex-nowrap mt-4">
              <span class="input-group-text" id="addon-wrapping">+243</span>
              <input type="text" name="telephone" id="telephone" class="form-control" placeholder="970001111" aria-label="telephone" aria-describedby="addon-wrapping" maxlength="12" required>
            </div>
          </div>

          <div class="mb-3">
            <input type="number" class="form-control" name="nb_reel" id="nb_reel" placeholder="Nombre réel" required>
          </div>

        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Annuler</button>
          <button type="submit" name="modifierInvite" class="btn btn-success">Modifier</button>
        </div>
      </form>
    </div>
  </div>
</div>


<!-- Add Table Modal -->
<div class="modal fade b" id="ajouterInvites" tabindex="-1">
      <div class="modal-dialog">
          <div class="modal-content bg-white">
              <div class="modal-header bg-warning text-dark">
                  <h5 class="modal-title">AJOUTER INVITES</h5>
                  <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
              </div>
              <form action="invites.php" method="POST">
                <div class="modal-body">
                        <div class="mb-3">
                            <input type="text" class="form-control" name="nom_invite" placeholder="Nom de l'Invité" required>
                        </div>
                        <div class="mb-3">
                            <input type="text" class="form-control" name="prenom_invite" placeholder="Prénom invité" required>
                        </div>
                        <?php
                          $tables = afficherTables($organisateur);
                        ?>
                          <div class="mb-3">
                              <select class="form-select" name="table" aria-label="Default select example" required>
                                  <option selected>Select Table...</option>
                                  <?php foreach ($tables as $table) { ?>
                                      <option value="<?= $table['id']; ?>"><?= htmlspecialchars($table['nom_table']); ?></option>
                                  <?php } ?>
                              </select>
                          </div>
                        <div class="mb-3">
                               <select class="form-select" name="appellation" aria-label="Default select example" required>
                                 <option selected>Vous etes...</option>
                                 <option value="Mr">Mr</option>
                                 <option value="Mme">Mme</option>
                                 <option value="Mlle">Mlle</option>
                                 <option value="Couple">Couple</option>
                                 <option value="Famille">Famille</option>

                               </select>
                        </div>
                        <div class="mb-3">
                            <div class="input-group flex-nowrap mt-4">
                                <span class="input-group-text" id="addon-wrapping">+243</span>
                                <input type="text" name="telephone" class="form-control" placeholder="970001111" aria-label="telephone" aria-describedby="addon-wrapping" maxlength="12">
                            </div>
                        </div>

                        <div class="mb-3">
                            <input type="number" class="form-control" name="nb_reel" placeholder="nbre reel" required>
                        </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" name="ajouterInvite" class="btn btn-success">Confirmer</button>
                </div>
              </form>
          </div>
      </div>
  </div>
  <!-- Zone des toasts -->
<div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 1100">
  <?php if (isset($_SESSION['success'])): ?>
    <div class="toast align-items-center text-bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true">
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
    <div class="toast align-items-center text-bg-danger border-0" role="alert" aria-live="assertive" aria-atomic="true">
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
      var toast = new bootstrap.Toast(toastEl, { delay: 3000 }) // 3 secondes
      toast.show()
    })
  })
</script>
    <script src="./js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@3.0.2/dist/chart.min.js"></script>
    <script src="./js/jquery-3.5.1.js"></script>
    <script src="./js/jquery.dataTables.min.js"></script>
    <script src="./js/dataTables.bootstrap5.min.js"></script>
    <script src="./js/script.js"></script>
    <!-- Afficher les données dans le modal -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
          var modifyInviteModal = document.getElementById('modifyInvite');
          modifyInviteModal.addEventListener('show.bs.modal', function (event) {
            var button = event.relatedTarget;
            // Récupération des attributs data-*
            var id        = button.getAttribute('data-id');
            var appellation = button.getAttribute('data-appellation');
            var nom       = button.getAttribute('data-nom');
            var prenom    = button.getAttribute('data-prenom');
            var id_table     = button.getAttribute('data-id_table');
            var nbReel    = button.getAttribute('data-nbreel');
            var telephone = button.getAttribute('data-telephone');
            // Injection dans les champs
            document.getElementById('id_invite').value = id;
            document.getElementById('appellation').value = appellation;
            document.getElementById('nom').value = nom;
            document.getElementById('prenom').value = prenom;
            document.getElementById('nb_reel').value = nbReel;
            document.getElementById('telephone').value = telephone;
            document.getElementById('id_table').value = id_table;
          });
        });
</script>
<!-- Script pour la recherche des invités dans la table -->
 <script>
      document.addEventListener("DOMContentLoaded", function () {
        const searchInput = document.getElementById("searchInput");
        const tableRows = document.querySelectorAll("tbody tr");

        searchInput.addEventListener("keyup", function () {
          const searchValue = this.value.toLowerCase().trim();

          tableRows.forEach(function (row) {
            // Récupère tout le texte de la ligne
            const rowText = row.textContent.toLowerCase();

            // Affiche la ligne si elle contient le texte recherché
            if (rowText.includes(searchValue)) {
              row.style.display = "";
            } else {
              row.style.display = "none";
            }
          });
        });
      });
   </script>
  </body>
</html>

