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
    <link rel="stylesheet" href="css/dataTables.bootstrap5.min.css" />
    <link rel="stylesheet" href="css/style.css" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <title>Libala_Mariage system Management/Organisateur</title>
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
                style="background-color: aliceblue;"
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
              <div class="text-muted small fw-bold text-uppercase px-3 mb-3">
                GERER EVENEMENT
              </div>
            </li>
           
            <li>
              <a href="tables.html" class="nav-link px-3">
                <span class="me-2"><i class="bi bi-table"></i></span>
                <span>Tables</span>
              </a>
            </li>
            <li>
              <a href="invites.html" class="nav-link px-3">
                <span class="me-2"><i class="bi bi-people"></i></span>
                <span>invités</span>
              </a>
            </li>
            
            <li>
              <a href="medias.html" class="nav-link px-3">
                <span class="me-2"><i class="bi bi-images"></i></i></span>
                <span>Medias</span>
              </a>
            </li>

            <li>
              <a href="qrCodeScan.html" class="nav-link px-3">
                <span class="me-2"><i class="fas fa-qrcode"></i></span>
                <span>Qr Code Scan</span>
              </a>
            </li>

            <li>
              <a href="boissons.html" class="nav-link px-3">
                <span class="me-2"><i class="bi bi-cup-straw"></i></span>
                <span>Boissons</span>
              </a>
            </li>
            <li>
              <a href="ajouterBoisson.html" class="nav-link px-3 active">
                <span class="me-2"><i class="bi bi-cup-straw"></i></span>
                <span>Ajouter Boisson</span>
              </a>
            </li>

          </ul>
        </nav>
      </div>
    </div>
    <!-- offcanvas -->
    <main class="mt-5 contenu-boissons">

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
                             <form action="">
                                  <div class="mb-3 mt-3">
                                    <input type="text" class="form-control" placeholder="Nom de la boisson" aria-label="drink">
                                  </div>
                                  <div class="mb-3">
                                    <label for="formFile" class="form-label">Image de la boisson</label>
                                    <input class="form-control" type="file" id="formFile">
                                  </div>
                                  <div class="mb-3">
                                     <input type="submit" class="btn btn-success" value="Ajouter">
                                  </div>
                             </form>

                             
                         </div>
                     </div>
                </div>
                <div class="col-sm-8 p-3 border-start">
                  <form action="">
                    <div class="row border p-2 bg-warning">
                          <div class="col-sm-9">
                              <h4 class="p-0">
                                 BOISSONS DISPONIBLES
                              </h4> 
                          </div>
                          <div class="col-sm-3">
                              <button class="btn btn-success p-1" type="submit">
                                  +AJOUTER
                              </button>
                          </div>
                             
                    </div>

                    <!-- LES CARTES DES BOISSONS DISPONIBLES -->
                    <div class="row me-2 cont-boiss-dispo">
                        
                          <div class="row">
                              <div class="col-sm-3 p-2">
                                <div class="card border carte-biere">
                                  <div class="card-body">
                                      <div class = "checkbox check-icon">
                                          <input type = "checkbox" value ="">
                                      </div>
                                      <div class="">
                                          <img src="boissons/simba.png" alt="SIMBA" class="drink-image">
                                          <div>SIMBA</div>
                                      </div>
                                  </div>
                                </div>
                              </div>
                              <div class="col-sm-3 p-2">
                                  <div class="card border carte-biere">
                                    <div class="card-body">
                                        <div class = "checkbox check-icon">
                                            <input type = "checkbox" value ="">
                                        </div>
                                        <div class="">
                                            <img src="boissons/tembo.webp" alt="SIMBA" class="drink-image">
                                            <div>TEMBO</div>
                                        </div>
                                    </div>
                                  </div>
                                </div>
          
                                <div class="col-sm-3 p-2">
                                  <div class="card border carte-biere">
                                    <div class="card-body">
                                        <div class = "checkbox check-icon">
                                            <input type = "checkbox" value ="">
                                        </div>
                                        <div class="">
                                            <img src="boissons/castel.png" alt="SIMBA" class="drink-image">
                                            <div>CASTEL</div>
                                        </div>
                                    </div>
                                  </div>
                                </div>
          
                                <div class="col-sm-3 p-2">
                                  <div class="card border carte-biere">
                                    <div class="card-body">
                                        <div class = "checkbox check-icon">
                                            <input type = "checkbox" value ="">
                                        </div>
                                        <div class="">
                                            <img src="boissons/booster cola.webp" alt="SIMBA" class="drink-image">
                                            <div>COCA</div>
                                        </div>
                                    </div>
                                  </div>
                                </div>

                                <div class="col-sm-3 p-2">
                                  <div class="card border carte-biere">
                                    <div class="card-body">
                                        <div class = "checkbox check-icon">
                                            <input type = "checkbox" value ="">
                                        </div>
                                        <div class="">
                                            <img src="boissons/simba.png" alt="SIMBA" class="drink-image">
                                            <div>SIMBA</div>
                                        </div>
                                    </div>
                                  </div>
                                </div>
                                <div class="col-sm-3 p-2">
                                    <div class="card border carte-biere">
                                      <div class="card-body">
                                          <div class = "checkbox check-icon">
                                              <input type = "checkbox" value ="">
                                          </div>
                                          <div class="">
                                              <img src="boissons/tembo.webp" alt="SIMBA" class="drink-image">
                                              <div>TEMBO</div>
                                          </div>
                                      </div>
                                    </div>
                                  </div>
            
                                  <div class="col-sm-3 p-2">
                                    <div class="card border carte-biere">
                                      <div class="card-body">
                                          <div class = "checkbox check-icon">
                                              <input type = "checkbox" value ="">
                                          </div>
                                          <div class="">
                                              <img src="boissons/castel.png" alt="SIMBA" class="drink-image">
                                              <div>CASTEL</div>
                                          </div>
                                      </div>
                                    </div>
                                  </div>
            
                                  <div class="col-sm-3 p-2">
                                    <div class="card border carte-biere">
                                      <div class="card-body">
                                          <div class = "checkbox check-icon">
                                              <input type = "checkbox" value ="">
                                          </div>
                                          <div class="">
                                              <img src="boissons/booster cola.webp" alt="SIMBA" class="drink-image">
                                              <div>COCA</div>
                                          </div>
                                      </div>
                                    </div>
                                  </div>

                                  <div class="col-sm-3 p-2">
                                    <div class="card border carte-biere">
                                      <div class="card-body">
                                          <div class = "checkbox check-icon">
                                              <input type = "checkbox" value ="">
                                          </div>
                                          <div class="">
                                              <img src="boissons/simba.png" alt="SIMBA" class="drink-image">
                                              <div>SIMBA</div>
                                          </div>
                                      </div>
                                    </div>
                                  </div>
                                  <div class="col-sm-3 p-2">
                                      <div class="card border carte-biere">
                                        <div class="card-body">
                                            <div class = "checkbox check-icon">
                                                <input type = "checkbox" value ="">
                                            </div>
                                            <div class="">
                                                <img src="boissons/tembo.webp" alt="SIMBA" class="drink-image">
                                                <div>TEMBO</div>
                                            </div>
                                        </div>
                                      </div>
                                    </div>
              
                                    <div class="col-sm-3 p-2">
                                      <div class="card border carte-biere">
                                        <div class="card-body">
                                            <div class = "checkbox check-icon">
                                                <input type = "checkbox" value ="">
                                            </div>
                                            <div class="">
                                                <img src="boissons/castel.png" alt="SIMBA" class="drink-image">
                                                <div>CASTEL</div>
                                            </div>
                                        </div>
                                      </div>
                                    </div>
              
                                    <div class="col-sm-3 p-2">
                                      <div class="card border carte-biere">
                                        <div class="card-body">
                                            <div class = "checkbox check-icon">
                                                <input type = "checkbox" value ="">
                                            </div>
                                            <div class="">
                                                <img src="boissons/booster cola.webp" alt="SIMBA" class="drink-image">
                                                <div>COCA</div>
                                            </div>
                                        </div>
                                      </div>
                                    </div>

                                    <div class="col-sm-3 p-2">
                                      <div class="card border carte-biere">
                                        <div class="card-body">
                                            <div class = "checkbox check-icon">
                                                <input type = "checkbox" value ="">
                                            </div>
                                            <div class="">
                                                <img src="boissons/simba.png" alt="SIMBA" class="drink-image">
                                                <div>SIMBA</div>
                                            </div>
                                        </div>
                                      </div>
                                    </div>
                                    <div class="col-sm-3 p-2">
                                        <div class="card border carte-biere">
                                          <div class="card-body">
                                              <div class = "checkbox check-icon">
                                                  <input type = "checkbox" value ="">
                                              </div>
                                              <div class="">
                                                  <img src="boissons/tembo.webp" alt="SIMBA" class="drink-image">
                                                  <div>TEMBO</div>
                                              </div>
                                          </div>
                                        </div>
                                      </div>
                
                                      <div class="col-sm-3 p-2">
                                        <div class="card border carte-biere">
                                          <div class="card-body">
                                              <div class = "checkbox check-icon">
                                                  <input type = "checkbox" value ="">
                                              </div>
                                              <div class="">
                                                  <img src="boissons/castel.png" alt="SIMBA" class="drink-image">
                                                  <div>CASTEL</div>
                                              </div>
                                          </div>
                                        </div>
                                      </div>
                
                                      <div class="col-sm-3 p-2">
                                        <div class="card border carte-biere">
                                          <div class="card-body">
                                              <div class = "checkbox check-icon">
                                                  <input type = "checkbox" value ="">
                                              </div>
                                              <div class="">
                                                  <img src="boissons/booster cola.webp" alt="SIMBA" class="drink-image">
                                                  <div>COCA</div>
                                              </div>
                                          </div>
                                        </div>
                                      </div>

                                      <div class="col-sm-3 p-2">
                                        <div class="card border carte-biere">
                                          <div class="card-body">
                                              <div class = "checkbox check-icon">
                                                  <input type = "checkbox" value ="">
                                              </div>
                                              <div class="">
                                                  <img src="boissons/simba.png" alt="SIMBA" class="drink-image">
                                                  <div>SIMBA</div>
                                              </div>
                                          </div>
                                        </div>
                                      </div>
                                      <div class="col-sm-3 p-2">
                                          <div class="card border carte-biere">
                                            <div class="card-body">
                                                <div class = "checkbox check-icon">
                                                    <input type = "checkbox" value ="">
                                                </div>
                                                <div class="">
                                                    <img src="boissons/tembo.webp" alt="SIMBA" class="drink-image">
                                                    <div>TEMBO</div>
                                                </div>
                                            </div>
                                          </div>
                                        </div>
                  
                                        <div class="col-sm-3 p-2">
                                          <div class="card border carte-biere">
                                            <div class="card-body">
                                                <div class = "checkbox check-icon">
                                                    <input type = "checkbox" value ="">
                                                </div>
                                                <div class="">
                                                    <img src="boissons/castel.png" alt="SIMBA" class="drink-image">
                                                    <div>CASTEL</div>
                                                </div>
                                            </div>
                                          </div>
                                        </div>
                  
                                        <div class="col-sm-3 p-2">
                                          <div class="card border carte-biere">
                                            <div class="card-body">
                                                <div class = "checkbox check-icon">
                                                    <input type = "checkbox" value ="">
                                                </div>
                                                <div class="">
                                                    <img src="boissons/booster cola.webp" alt="SIMBA" class="drink-image">
                                                    <div>COCA</div>
                                                </div>
                                            </div>
                                          </div>
                                        </div>

                                        <div class="col-sm-3 p-2">
                                          <div class="card border carte-biere">
                                            <div class="card-body">
                                                <div class = "checkbox check-icon">
                                                    <input type = "checkbox" value ="">
                                                </div>
                                                <div class="">
                                                    <img src="boissons/simba.png" alt="SIMBA" class="drink-image">
                                                    <div>SIMBA</div>
                                                </div>
                                            </div>
                                          </div>
                                        </div>
                                        <div class="col-sm-3 p-2">
                                            <div class="card border carte-biere">
                                              <div class="card-body">
                                                  <div class = "checkbox check-icon">
                                                      <input type = "checkbox" value ="">
                                                  </div>
                                                  <div class="">
                                                      <img src="boissons/tembo.webp" alt="SIMBA" class="drink-image">
                                                      <div>TEMBO</div>
                                                  </div>
                                              </div>
                                            </div>
                                          </div>
                    
                                          <div class="col-sm-3 p-2">
                                            <div class="card border carte-biere">
                                              <div class="card-body">
                                                  <div class = "checkbox check-icon">
                                                      <input type = "checkbox" value ="">
                                                  </div>
                                                  <div class="">
                                                      <img src="boissons/castel.png" alt="SIMBA" class="drink-image">
                                                      <div>CASTEL</div>
                                                  </div>
                                              </div>
                                            </div>
                                          </div>
                    
                                          <div class="col-sm-3 p-2">
                                            <div class="card border carte-biere">
                                              <div class="card-body">
                                                  <div class = "checkbox check-icon">
                                                      <input type = "checkbox" value ="">
                                                  </div>
                                                  <div class="">
                                                      <img src="boissons/booster cola.webp" alt="SIMBA" class="drink-image">
                                                      <div>COCA</div>
                                                  </div>
                                              </div>
                                            </div>
                                          </div>

                                          <div class="col-sm-3 p-2">
                                            <div class="card border carte-biere">
                                              <div class="card-body">
                                                  <div class = "checkbox check-icon">
                                                      <input type = "checkbox" value ="">
                                                  </div>
                                                  <div class="">
                                                      <img src="boissons/simba.png" alt="SIMBA" class="drink-image">
                                                      <div>SIMBA</div>
                                                  </div>
                                              </div>
                                            </div>
                                          </div>
                                          <div class="col-sm-3 p-2">
                                              <div class="card border carte-biere">
                                                <div class="card-body">
                                                    <div class = "checkbox check-icon">
                                                        <input type = "checkbox" value ="">
                                                    </div>
                                                    <div class="">
                                                        <img src="boissons/tembo.webp" alt="SIMBA" class="drink-image">
                                                        <div>TEMBO</div>
                                                    </div>
                                                </div>
                                              </div>
                                            </div>
                      
                                            <div class="col-sm-3 p-2">
                                              <div class="card border carte-biere">
                                                <div class="card-body">
                                                    <div class = "checkbox check-icon">
                                                        <input type = "checkbox" value ="">
                                                    </div>
                                                    <div class="">
                                                        <img src="boissons/castel.png" alt="SIMBA" class="drink-image">
                                                        <div>CASTEL</div>
                                                    </div>
                                                </div>
                                              </div>
                                            </div>
                      
                                            <div class="col-sm-3 p-2">
                                              <div class="card border carte-biere">
                                                <div class="card-body">
                                                    <div class = "checkbox check-icon">
                                                        <input type = "checkbox" value ="">
                                                    </div>
                                                    <div class="">
                                                        <img src="boissons/booster cola.webp" alt="SIMBA" class="drink-image">
                                                        <div>COCA</div>
                                                    </div>
                                                </div>
                                              </div>
                                            </div>
                            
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
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
