<?php
  session_start();
  $organisateur = $_SESSION['user_id'];
  $nom_org = $_SESSION['prenom'];
  $successMessage = '';

  if (isset($_SESSION['success_message'])) {
      $successMessage = $_SESSION['success_message'];
      unset($_SESSION['success_message']);
  }
  include_once 'TRAITEMENTS/fonctions.php';

       if(isset($_GET['idsup'])){
          $idorg = $_GET['idsup'];
          deleteOrganisateur($idorg);
        }
       
       if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['AjouterOrganisateur'])){
            $nom_org = strtoupper($_POST['nom_org']);
            $prenom_org = ucfirst($_POST['prenom_org']);
            $telephone = $_POST['telephone'];
            $role = $_POST['role'];
            $username = strtolower(generateUsername($_POST['nom_org'], $_POST['prenom_org']));
            $mtpass = generatePassword($_POST['nom_org'], $_POST['prenom_org']);
            //verifer si l'organisateur existe deja 
            if(!siOrganisateurExiste($username, $mtpass, $telephone)){
                 creerOrganisateur($nom_org, $prenom_org, $username, $mtpass, $telephone, $role);
            }else if(siOrganisateurExiste($username, $mtpass, $telephone)){
                echo "<script>alert('Organisateur deja existant !')</script>";
                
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
    <title>ATECH LIBALA - ORGANISATEUR</title>
    <style>
      #pagination .page-item .page-link {
        color: goldenrod;
        border: 1px solid goldenrod;
      }

      #pagination .page-item.active .page-link {
        background-color: goldenrod;
        color: white;
        border-color: goldenrod;
      }
    </style>
  </head>
  <?php if (!empty($successMessage)) : ?>
<script>
    window.addEventListener('DOMContentLoaded', () => {
        alert("<?= htmlspecialchars($successMessage, ENT_QUOTES) ?>");
    });
</script>
<?php endif; ?>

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
              <a href="organisateur.php" class="nav-link px-3 active">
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
    <main class="mt-5 p-4 animate__animated animate__fadeIn">
  <div class="container mt-4">

    <!-- En-tête -->
    <div class="row align-items-center mb-3">
      <div class="col-md-8">
        <h5 class="section-title m-0 p-3">ORGANISATEURS DES ÉVÉNEMENTS</h5>
      </div>
      <div class="col-md-4 text-end">
        <button class="btn btn-success" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight">
          + Organisateur
        </button>
      </div>
    </div>

    <!-- Contenu principal -->
    <div class="bg-white border rounded shadow-sm p-3">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="m-0">Liste des organisateurs</h5>
        <input type="search" id="searchInput" class="form-control w-25" placeholder="Recherche...">
      </div>

      <div class="table-responsive">
        <table class="table table-bordered table-hover table-sm event-table" id="organisateurTable">
          <thead>
            <tr>
              <th>#</th>
              <th>Nom</th>
              <th>Prénom</th>
              <th>User</th>
              <th>Mot de passe</th>
              <th>Rôle</th>
              <th>Mobile</th>
              <th colspan="2" class="text-center">Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php
              $organisateurs = readOrganisateurs();
              $compteur = 1;
              foreach ($organisateurs as $organisateur) {
                  echo "<tr>";
                  echo "<td>" . $compteur . "</td>";
                  echo "<td>" . htmlspecialchars($organisateur['nom']) . "</td>";
                  echo "<td>" . htmlspecialchars($organisateur['prenom']) . "</td>";
                  echo "<td>" . htmlspecialchars($organisateur['username']) . "</td>";
                  echo "<td>" . htmlspecialchars($organisateur['mtpass']) . "</td>";
                  echo "<td>" . htmlspecialchars($organisateur['role']) . "</td>";
                  echo "<td>" . htmlspecialchars($organisateur['telephone']) . "</td>";
                  echo "<td class='text-center'><a href='modifierOrgan.php?id=" . $organisateur['id'] . "' title='Modifier'><i class='bi bi-pen'></i></a></td>";
                  echo "<td class='text-center'><a href='organisateur.php?idsup=" . $organisateur['id'] . "' class='text-danger' onclick=\"return confirm('Êtes-vous sûr ?');\"><i class='bi bi-trash'></i></a></td>";
                  echo "</tr>";
                  $compteur++;
              }
            ?>
          </tbody>
        </table>
      </div>

      <div class="pagination-container">
        <nav>
          <ul class="pagination pagination-sm" id="pagination"></ul>
        </nav>
      </div>
    </div>
  </div>
</main>

<!-- Offcanvas personnalisé -->
<div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasRight" aria-labelledby="offcanvasRightLabel">
  <div class="offcanvas-header section-title">
    <h5 class="offcanvas-title" id="offcanvasRightLabel">Créer Organisateur</h5>
    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <div class="offcanvas-body">
    <form action="organisateur.php" method="POST">
      <div class="">
        <label for="nomOrganisateur" class="form-label">Nom Organisateur</label>
        <input name="nom_org" type="text" class="form-control" id="nomOrganisateur" placeholder="Entrez le nom de l'organisateur" required>
      </div>

      <div class="">
        <label for="prenomOrganisateur" class="form-label">Prénom Organisateur</label>
        <input name="prenom_org" type="text" class="form-control" id="prenomOrganisateur" placeholder="Entrez le prénom de l'organisateur" required>
      </div>

      <div class="">
        <label for="role" class="form-label">Rôle</label>
        <select class="form-select" id="role" name="role" required>
          <option value="" disabled selected>Choisir un rôle...</option>
          <option value="admin">Administrateur</option>
          <option value="organisateur">Organisateur</option>
        </select>
      </div>

      <div class="mb-5">
        <label for="telephone" class="form-label">Téléphone</label>
        <div class="input-group">
          <span class="input-group-text">+243</span>
          <input type="text" name="telephone" class="form-control" id="telephone" placeholder="970001111" maxlength="10" required>
        </div>
      </div>

      <button type="submit" class="btn btn-success w-100" name="AjouterOrganisateur">Créer Organisateur</button>
    </form>
  </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
  // Recherche dynamique
  document.getElementById('searchInput').addEventListener('keyup', function () {
    const filter = this.value.toLowerCase();
    const rows = document.querySelectorAll('#organisateurTable tbody tr');

    rows.forEach(row => {
      const text = row.innerText.toLowerCase();
      row.style.display = text.includes(filter) ? '' : 'none';
    });
  });

  // Pagination JS simple
  document.addEventListener("DOMContentLoaded", function () {
    const rows = document.querySelectorAll("#organisateurTable tbody tr");
    const rowsPerPage = 7;
    const pagination = document.getElementById("pagination");
    let currentPage = 1;

    function showPage(page) {
      const start = (page - 1) * rowsPerPage;
      const end = start + rowsPerPage;
      rows.forEach((row, i) => {
        row.style.display = i >= start && i < end ? '' : 'none';
      });
    }

    function setupPagination() {
      const pageCount = Math.ceil(rows.length / rowsPerPage);
      pagination.innerHTML = '';
      for (let i = 1; i <= pageCount; i++) {
        const li = document.createElement('li');
        li.className = 'page-item' + (i === currentPage ? ' active' : '');
        li.innerHTML = `<a class="page-link" href="#">${i}</a>`;
        li.addEventListener('click', function (e) {
          e.preventDefault();
          currentPage = i;
          showPage(currentPage);
          setupPagination();
        });
        pagination.appendChild(li);
      }
    }

    showPage(currentPage);
    setupPagination();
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
