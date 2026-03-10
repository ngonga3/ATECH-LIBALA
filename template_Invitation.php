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
      <style>
        body {
            font-family: 'Cormorant Garamond', serif;
            background-color: #f8f8f8;
            color: #333;
        }

        @media print {
          body * {
            visibility: hidden !important;
          }

          main.contenu-boissons, 
          main.contenu-boissons * {
            visibility: visible !important;
          }

          main.contenu-boissons {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            background: white;
            z-index: 10000;
            padding: 20px;
          }

          nav, .offcanvas, .navbar, .sidebar-nav {
            display: none !important;
          }
        }


        
        .invitation-card {
            max-width: 800px;
            margin: 50px auto;
            background-color: #fff;
            border-radius: 5px;
            overflow: hidden;
            position: relative;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
        }
        #florial-right{
            margin-left: -15px;
        }
        
        .border-frame {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            border: 1px solid #ccc;
            margin: 20px;
            pointer-events: none;
            z-index: 10;
        }
        
        .corner-decoration {
            position: absolute;
            width: 40px;
            height: 40px;
            background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 40 40"><path d="M1,1 C20,1 39,20 39,39" fill="none" stroke="%23aaa" stroke-width="1"/><path d="M1,5 C20,5 35,20 35,39" fill="none" stroke="%23aaa" stroke-width="1"/></svg>');
            background-size: contain;
        }
        
        .top-left {
            top: 15px;
            left: 15px;
        }
        
        .top-right {
            top: 15px;
            right: 15px;
            transform: rotate(90deg);
        }
        
        .bottom-left {
            bottom: 15px;
            left: 15px;
            transform: rotate(-90deg);
        }
        
        .bottom-right {
            bottom: 15px;
            right: 15px;
            transform: rotate(180deg);
        }
        
        .card-content {
            display: flex;
            padding: 30px;
        }
        
        .image-container {
            flex: 1;
            position: relative;
            min-height: 300px;
            margin-bottom: 100px; /* Added space below for QR code */
        }
        
        .couple-image {
            width: 90%;
            height: auto;
            border-radius: 80%;
            position: relative;
            z-index: 1;
        }
        
        .floral-overlay {
            position: absolute;
            z-index: 2;
        }
        
        .floral-top-left {
            top: -15px;
            left: -15px;
            width: 80px;
            height: 80px;
        }
        
        .floral-bottom-right {
            bottom: -25px;
            right: -15px;
            width: 120px;
            height: 120px;
        }
        
        .floral-image {
            width: 100%;
            height: 100%;
            object-fit: contain;
            border-radius: 60px;
        }
        
        .text-container {
            flex: 1;
            padding: 20px 30px;
            text-align: center;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        
        .save-date {
            text-transform: uppercase;
            letter-spacing: 2px;
            font-size: 14px;
            margin-bottom: 20px;
            color: #555;
        }
        
        .couple-names {
            font-family: 'Dancing Script', cursive;
            font-size: 48px;
            margin-bottom: 20px;
            line-height: 1.1;
        }
        
        .couple-names .ampersand {
            color:rgb(169, 11, 11);
            font-size: 42px;
        }
        
        .invite-text {
            text-transform: uppercase;
            letter-spacing: 1px;
            font-size: 14px;
            line-height: 1.5;
            margin-bottom: 30px;
            color: #555;
        }
        
        .date-time {
            font-size: 18px;
            margin-bottom: 30px;
            border-top: 1px solid #b23a5c;
            border-bottom: 1px solid #b23a5c;
            padding: 10px 0;
        }
        
        .church-icon {
            margin-bottom: 15px;
            color:rgb(172, 2, 2);
        }
        
        .venue-name {
            font-weight: 600;
            margin-bottom: 5px;
        }
        
        .venue-address {
            font-size: 16px;
            line-height: 1.4;
        }
        
        .qr-code-under-photo {
            display: flex;
            flex-direction: column;
            align-items: center;
            position: absolute;
            bottom: -120px;
            left: 50%;
            transform: translateX(-50%);
            width: 100%;
            text-align: center;
            background-color: rgba(255, 255, 255, 0.9);
            padding: 10px;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }
        
        .qr-code-label {
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #555;
            margin-bottom: 5px;
        }
        
        .qr-code-image {
            border: 1px solid #eee;
            padding: 5px;
            background-color: white;
            width: 100px;
            height: 100px;
        }
        
        @media (max-width: 767px) {
            .card-content {
                flex-direction: column;
            }
            
            .image-container {
                margin-bottom: 20px;
            }
            
            .couple-names {
                font-size: 36px;
            }
            
            .date-time {
                font-size: 16px;
            }
        }
      </style>
    <title>Atech Libala - Evenement</title>
  </head>
  <body class=" ">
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
              <a href="template_invitation.php" class="nav-link px-3 active">
                <span class="me-2"><i class="bi bi-cup-straw"></i></span>
                <span>Invitation</span>
              </a>
            </li>      

          </ul>
        </nav>
      </div>
    </div>
    <!-- offcanvas -->
    <main class="mt-5 contenu-boissons"><br>
        <hr>
      
      <!-- MODELE INVITATION -->
      <div class="container">
        <div class="invitation-card">
            <div class="border-frame"></div>
            <div class="corner-decoration top-left"></div>
            <div class="corner-decoration top-right"></div>
            <div class="corner-decoration bottom-left"></div>
            <div class="corner-decoration bottom-right"></div>
            
            <div class="card-content">
                <div class="image-container">
                    <img src="images/benoit 1.jpg" alt="Catrise and Will" class="couple-image">
                    
                    <!-- Floral decorations -->
                    <div class="floral-overlay floral-top-left">
                        <img src="images/f1.jpg" alt="White Rose Decoration" class="floral-image">
                    </div>
                    
                    <div class="floral-overlay floral-bottom-right">
                        <img src="images/f1.jpg" alt=" " class="floral-image" id="florial-right">
                    </div>
                    
                    <!-- QR Code under the couple's photo -->
                    <div class="qr-code-under-photo">
                        <!--<div class="qr-code-label">Scannez pour plus d'informations</div>-->
                        <img src="https://api.qrserver.com/v1/create-qr-code/?data=https://catrise-and-will-wedding.example.com&size=100x100" alt="Wedding Information QR Code" class="qr-code-image">
                    </div>
                </div>
                
                <div class="text-container">
                    <div class="save-date"><img src="images/logo.png" alt="" style="width:50px; height: 50px"></div>
                    <h1 class="couple-names">Catrise <span class="ampersand">&</span> Will</h1>
                    <div class="invite-text">Invite you to celebrate<br>their marriage</div>
                    
                    <div class="date-time">
                        Saturday, May 15 | 5PM
                    </div>
                    
                    <div class="church-icon">
                        <svg width="30" height="30" viewBox="0 0 512 512">
                            <path fill="#b23a5c" d="M256 0L0 160v32h512v-32L256 0zM112 192v320h288V192H112z M288 384c0 17.7-14.3 32-32 32s-32-14.3-32-32V288c0-17.7 14.3-32 32-32s32 14.3 32 32v96z"/>
                        </svg>
                    </div>
                    
                    <div class="venue-name">NEW VALLEY CHURCH</div>
                    <div class="venue-address">
                        101 E Comstock Dr, Chandler,<br>
                        AZ 85225
                    </div>
                </div>
            </div>
        </div>
      </div>
      <hr>
      <!-- FIN DU MODELE INVITATION -->
    </main>



    <script src="./js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@3.0.2/dist/chart.min.js"></script>
    <script src="./js/jquery-3.5.1.js"></script>
    <script src="./js/jquery.dataTables.min.js"></script>
    <script src="./js/dataTables.bootstrap5.min.js"></script>
    <script src="./js/script.js"></script>

  </body>
</html>



