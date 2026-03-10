<?php 
  session_start();
  $organisateur = $_SESSION['user_id'];
  $nom_org = $_SESSION['prenom'];
  include_once 'TRAITEMENTS/fonctions.php'; 

  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
     $nbre_de_tour = $_POST['nbre_tour'];

  }
  ?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>FACTURE - Boissons - evenement</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: #000;
      color: #fff;
      padding: 40px 0;
    }

    .invoice-container {
      background: #111;
      color: #f8f8f8;
      max-width: 800px;
      margin: auto;
      padding: 40px;
      border: 1px solid #444;
      border-radius: 12px;
      box-shadow: 0 0 20px rgba(255, 215, 0, 0.3);
    }

    .gold-text {
      color: #FFD700;
    }

    table th, table td {
      color: #f8f8f8;
      border-color: #FFD700;
    }

    .total-box {
      background: #222;
      padding: 20px;
      border-radius: 8px;
      margin-top: 20px;
    }

    .signature-line {
      border-top: 1px solid #FFD700;
      width: 200px;
      margin-top: 40px;
    }

    .terms, .payment-method {
      font-size: 0.85rem;
      color: #bbb;
      margin-top: 30px;
    }

    .invoice-actions {
      max-width: 800px;
      margin: 20px auto;
      display: flex;
      justify-content: flex-end;
      gap: 10px;
    }

    @media print {
      .invoice-container {
        background: #fff !important;
        color: #000 !important;
      }

      .invoice-container {
        box-shadow: none;
        border: none;
        color: #000;
      }

      .gold-text, h1, h4, h5 {
        color: #000 !important;
      }

      .total-box {
        background: none;
        border: none;
      }

      .invoice-actions {
        display: none !important;
      }
    }
  </style>
</head>
<body>

  <!-- Buttons -->
  <div class="invoice-actions">
    <button class="btn btn-warning" onclick="window.print()">🖨️ Imprimer</button>
    <button class="btn btn-dark" onclick="downloadPDF()">⬇️ Télécharger PDF</button>
  </div>

  <!-- Invoice -->
  <div id="invoice" class="invoice-container">
    <div class="text-center">
      <img src="images/logo.png" alt="Logo" style="height: 80px;">
      <h1 class="gold-text mt-2">Atech Libala</h1>
      <h5>FACTURATION DES BOISSONS</h5>
    </div>

    <div class="d-flex justify-content-between mt-4">
      <div>
        <h5>INVOICE TO:</h5>
        <p><strong>
          <?php 
          $donnees = recupererCodeEvent($organisateur);
          $code_evenement = isset($donnees['code_even']) ? $donnees['code_even'] : null;
          echo $code_evenement;
          ?>
        </strong><br><?php $maries = afficherMaries($organisateur);
                echo $maries['mari'];
                echo " & ";
                echo $maries['femme'];  ?></p>
      </div>
      <div class="text-end">
        <h5 class="gold-text">INVOICE</h5>
        <p><strong>NO:</strong> <?php echo $code_evenement;?><br><strong>Date:</strong> <?php echo date('d-m-Y'); ?></p>
      </div>
    </div>

    <table class="table table-bordered table-dark text-center align-middle mt-4">
      <thead class="table-gold text-uppercase">
        <tr class="gold-text">
          <th>No</th>
          <th>Description</th>
          <th>Qty.</th>
          <th>Total</th>
        </tr>
      </thead>
      <tbody>
       <?php
            $boissons = boissonEtNombreDeChoix($organisateur);
            $compteur = 1;
            $tot_general = 0;
            foreach ($boissons as $boisson) {
                $nbre_choix = $boisson['nb_choix'];
                $qty = $nbre_choix * $nbre_de_tour; // Assurez-vous que $nbre_de_tour est défini
                $prix = $boisson['prix_init'];
                $prix_total = $qty * $prix;
                $nom_boisson = $boisson['nom_boisson'];
                $tot_general += $prix_total;
                echo "<tr>
                        <td>$compteur</td>
                        <td>$nom_boisson</td>
                        <td>$qty</td>
                        <td>CDF ".number_format($prix_total, 0, ',', ' ')."</td>
                      </tr>";
                $compteur++;
            }
        ?>

        
      </tbody>
    </table>

    <div class="text-end total-box">
      <p><strong>SUB TOTAL:</strong>CDF <?php echo number_format($tot_general, 0, ',', ' ');?></p>
      <!--<p><strong>TAX:</strong> $50</p>-->
      <h5 class="gold-text"><strong>TOTAL: </strong><?php echo number_format($tot_general, 0, ',', ' '); ?> CDF</h5>
    </div>

    <div class="mt-5 text-center">
      <p>Pour Atech Libala</p>
      <div class="signature-line mx-auto"></div>
      <p class="mt-2">Signature</p>
    </div>
<!--
    <div class="row mt-4">
      <div class="col-md-6 terms">
        <h6>Terms & Conditions</h6>
        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed diam nonummy nibh euismod tincidunt ut laoreet dolore magna aliquam erat volutpat. Ut wisi enim.</p>
      </div>
      <div class="col-md-6 payment-method">
        <h6>Payment Method</h6>
        <p>Invoice No: 431 135 234 022<br>
        Name: Andres Smith<br>
        Email: andressmith@gmail.com</p>
      </div>
    </div>-->
  </div>

  <!-- html2pdf CDN -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
  <script>
    function downloadPDF() {
      const element = document.getElementById('invoice');
      const opt = {
        margin: 2,
        filename: 'Atech_libala facture boisson.pdf',
        image: { type: 'jpeg', quality: 0.98 },
        html2canvas: { scale: 2 },
        jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' }
      };
      html2pdf().from(element).set(opt).save();
    }
  </script>

</body>
</html>
