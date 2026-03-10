<?php
        session_start();
        include 'TRAITEMENTS/fonctions.php';

        $organisateur = $_SESSION['organ'] ?? null;
        $id_invite = $_SESSION['invite_id'] ?? null;
        
        // Vérification de la validité des sessions
        if (!$organisateur || !$id_invite) {
            // Redirection vers la page de login des invités
            header("Location: invites_login.php");
            exit;
        }

        if (isset($_GET['id_organisateur']) && isset($_GET['id_invite'])) {
            $organisateur = $_GET['id_organisateur'];
            $id_invite = $_GET['id_invite'];
            $_SESSION['organ'] = $organisateur;
            $_SESSION['invite_id'] = $id_invite;
        }

        $popup = ''; // pour déterminer la modale à afficher

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['valider_choix'])) {
            // Récupérer le nombre réel d'invités et de choix déjà faits
            $disabled_val_botton = 'disabled';
            $nbre_reel_invites = recupererNbInvites($id_invite);
            $nbre_choix = compterChoix($id_invite);
            $toast_message = "";
            $toast_class = "";
            $id_boisson = null;
            if (isset($_POST['boisson_selection']) && !empty($_POST['boisson_selection'])) {
                $id_boisson = $_POST['boisson_selection'];
            } elseif (isset($_POST['id_boisson']) && !empty($_POST['id_boisson'])) {
                $id_boisson = $_POST['id_boisson'];
            } else {
                $popup = 'erreur_selection';
            }

            if ($popup !== 'erreur_selection') {
                // Validation: ne pas dépasser le nombre réel
                if ($nbre_reel_invites !== null && $nbre_choix !== null) {
                    $nbre_reel_invites = $nbre_reel_invites['nb_reel'];
                    $nbre_choix = $nbre_choix['nb_choix'];
                    if ($nbre_choix >= $nbre_reel_invites) {
                        $toast_message = "Vous avez déjà atteint le nombre maximum de choix.";
                        $toast_class = "danger";
                        $popup = 'erreur_max_choix';
                    } else {
                        try {
                            enregistrerChoix($id_boisson, $id_invite);
                            // Vider la variable de choix après enregistrement
                            unset($_POST['boisson_selection']);
                            unset($_POST['id_boisson']);
                            $popup = 'succes';
                        } catch (Exception $e) {
                            $popup = 'erreur_exception';
                        }
                    }
                } else {
                    $toast_message = "Erreur de chargement des données.";
                    $toast_class = "danger";
                    $popup = 'erreur_donnees';
                }
            }
        }
        $disabled_val_botton = 'enabled';
?>

    
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invitation de Mariage -  
        <?php $maries = afficherMaries($organisateur);
                echo $maries['mari'];
                echo " & ";
                echo $maries['femme']; 
        ?>
    </title>
    <!-- Bootstrap 5 CSS -->
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
     <link rel="stylesheet" href="css/dataTables.bootstrap5.min.css" />
     <!-- Bootstrap CSS -->
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Bootstrap JS (avec Popper inclus) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script> 
    <!--html to pdf -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

    <!-- Font Awesome pour les icônes -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Lato:wght@300;400;700&family=Cormorant+Garamond:wght@400;600;700&family=Dancing+Script:wght@400;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --gold: #D4AF37;
            --dark-gold: #B8860B;
            --brown: #3E2723;
            --cream: #FFF8E1;
            --light-cream: #FFFDF5;
            --shadow: rgba(0, 0, 0, 0.08);
            --trans-gold: rgba(212, 175, 55, 0.15);
        }
       html, body {
            margin: 0;
            padding: 0;
            overflow-x: hidden;
            width: 100%;
            }

        
        body {
            font-family: 'Lato', sans-serif;
            background-color: var(--light-cream);
            color: #333;
            line-height: 1.6;       
        }

        .script-font {
            font-family: 'Dancing Script', cursive;
        }
        
        .serif-font {
            font-family: 'Cormorant Garamond', serif;
        }
        
        .header {
            background-color: white;
            padding: 15px 0;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            width: 100%;
            z-index: 1000;
            box-shadow: 0 2px 15px var(--shadow);
            transition: all 0.3s ease;
            height: 75px;
        }
        
        .logo-title {
            display: flex;
            align-items: center;
            justify-content: flex-start;
            padding: 0 15px;
        }
        
        .conteneur-logo {
            display: flex;
            justify-content: center;
            align-items: center;
            background-color: #ffffff;
            padding: 0px;
            width:  80px;
            border-radius: 50%;
            margin-right: 15px;
            box-shadow: 0 4px 12px rgba(184, 135, 11, 0.95);
            transition: transform 0.3s ease;
        }
        
        .conteneur-logo:hover {
            transform: scale(1.05);
        }
        
        .logo-invitation {
            width: 50px;
            height: 40%;
        }
        
        .title {
            font-family: 'Playfair Display', serif;
            color: var(--dark-gold);
            margin: 0;
            text-transform: uppercase;
            font-weight: 700;
            letter-spacing: 1px;
        }
        
        .main-content {
            background-color: white;
            border-radius: 16px;
            box-shadow: 0 4px 20px var(--shadow);
            margin: 70px auto 25px;
            padding: 30px 20px;
            position: relative;
            overflow: hidden;
            max-width: 800px;
        }
        
        /* Hearts Animation Styles */
        .hearts-container {
            position: absolute;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            pointer-events: none;
            z-index: 1;
            overflow: hidden;
        }
        
        .heart {
            position: absolute;
            color: var(--dark-gold);
            z-index: 1;
            font-size: 1.5rem;
            opacity: 0.6;
            pointer-events: none;
        }
        
        /* Video Section */
        
        .video-container {
            position: relative;
            width: 100%;
            margin-bottom: 30px;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 8px 20px var(--shadow);
            background-color: var(--cream);
        }
        
        .video-item {
            position: relative;
            width: 100%;
            height: auto;
        }
        
        .wedding-video {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            border-radius: 12px;
        }
        
        /* Portrait videos */
        .video-item.portrait .wedding-video {
            height: auto;
            aspect-ratio: 9 / 16;
        }
        
        /* Landscape videos */
        .video-item.landscape .wedding-video {
            height: auto;
            aspect-ratio: 16 / 9;
        }

        /* Video Section Enhancements */
        
        .video-item.active {
            display: block;
        }

        .wedding-video {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 12px;
            transition: all 0.5s ease;
        }

        .video-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(to bottom, rgba(0,0,0,0.2), rgba(0,0,0,0.4));
            display: flex;
            justify-content: center;
            align-items: center;
            opacity: 0;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .video-container:hover .video-overlay {
            opacity: 1;
        }

        .play-button {
            width: 70px;
            height: 70px;
            background-color: rgba(184, 134, 11, 0.8);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
            border: 3px solid rgba(255, 255, 255, 0.7);
        }

        .play-button:hover {
            transform: scale(1.1);
            background-color: var(--dark-gold);
        }

        .play-button i {
            color: white;
            font-size: 28px;
            margin-left: 5px;
        }

        .play-button.playing i {
            margin-left: 0;
        }

        .play-button.playing i:before {
            content: "\f04c"; /* Pause icon */
        }

        .video-placeholder {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            background-color: rgba(255, 248, 225, 0.8);
            border-radius: 12px;
        }

        .video-message {
            padding: 20px;
            border-radius: 8px;
            background-color: white;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            color: var(--brown);
        }

        .text-gold {
            color: var(--dark-gold);
        }

        /* Responsive adjustments */
        @media (max-width: 576px) {
            .play-button {
                width: 50px;
                height: 50px;
            }
            
            .play-button i {
                font-size: 20px;
            }
        }

        @media (min-width: 992px) {
            .play-button {
                width: 80px;
                height: 80px;
            }
            
            .play-button i {
                font-size: 32px;
            }
        }
        
        /* Couple Names */
        .couple-names-wrapper {
            position: relative;
            text-align: center;
            margin: 15px 0 30px;
            padding: 20px 0;
        }
        
        .couple-names {
            font-family: 'Dancing Script', cursive;
            font-weight: 700;
            font-size: 2.5rem;
            margin: 0;
            color: var(--dark-gold);
            position: relative;
            z-index: 2;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.1);
        }
        
        .couple-names-bg {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 250px;
            height: 100px;
            background-color: var(--trans-gold);
            border-radius: 50%;
            filter: blur(30px);
            z-index: 1;
        }
        
        /* Section Styles */
        .section-title {
            background: linear-gradient(to right, var(--dark-gold), var(--gold), var(--dark-gold));
            color: white;
            padding: 12px 20px;
            margin: 35px -20px 25px;
            font-weight: 700;
            text-align: center;
            text-transform: uppercase;
            position: relative;
            font-family: 'Playfair Display', serif;
            letter-spacing: 1px;
            font-size: 1.2rem;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }
        
        .section-title::after {
            content: "AL";
            position: absolute;
            bottom: -15px;
            left: 50%;
            transform: translateX(-50%);
            font-size: 1.2rem;
            color: var(--dark-gold);
            background-color: white;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid var(--dark-gold);
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }
        
        /* Invitation Details */
        .invitation-text {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.2rem;
            text-align: center;
            line-height: 1.6;
            margin-bottom: 20px;
        }
        
        .guest-name {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            font-size: 1.4rem;
            text-align: center;
            margin-bottom: 15px;
            color: var(--brown);
        }
        
        .invitation-details {
            background-color: var(--cream);
            padding: 20px;
            border-radius: 12px;
            margin: 25px 0;
            box-shadow: 0 4px 10px var(--shadow);
        }
        
        .invitation-details ul {
            margin-bottom: 0;
        }
        
        .invitation-details li {
            margin-bottom: 10px;
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.1rem;
        }
        
        .invitation-details li:first-child {
            font-weight: 700;
            margin-bottom: 15px;
            font-size: 1.2rem;
            color: var(--dark-gold);
        }
        
        /* QR Code */
        .qr-code {
            text-align: center;
            margin: 30px 0;
            padding: 20px;
            background-color: white;
            border-radius: 12px;
            box-shadow: 0 4px 15px var(--shadow);
            border: 1px solid var(--cream);
        }
        
        .qr-code img {
            max-width: 200px;
            margin: 0 auto 15px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }
        
        .qr-note {
            font-style: italic;
            color: #666;
            margin: 10px 0 0;
            font-size: 0.9rem;
        }
        
        /* Download Button */
        .download-btn {
            display: block;
            background: linear-gradient(to right, #2ecc71, #27ae60);
            color: white;
            text-align: center;
            padding: 14px 20px;
            margin: 30px auto;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
            max-width: 300px;
            box-shadow: 0 4px 12px rgba(46, 204, 113, 0.3);
            text-transform: uppercase;
            letter-spacing: 1px;
            font-size: 0.9rem;
        }
        
        .download-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 15px rgba(46, 204, 113, 0.4);
            color: white;
        }
        
        /* Gallery Carousel */
        .carousel {
            margin: 30px 0;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 8px 20px var(--shadow);
        }
        
        .carousel-item img {
            height: 500px;
            object-fit: cover;
        }
        
        .carousel-control-prev, .carousel-control-next {
            background-color: rgba(0, 0, 0, 0.4);
            width: 40px;
            height: 40px;
            top: 50%;
            transform: translateY(-50%);
            border-radius: 50%;
            opacity: 0.8;
        }
        
        .carousel-control-prev:hover, .carousel-control-next:hover {
            opacity: 1;
        }
        
        .carousel-indicators {
            bottom: 10px;
        }
        
        .carousel-indicators [data-bs-target] {
            background-color: var(--dark-gold);
            width: 12px;
            height: 12px;
            border-radius: 50%;
            margin: 0 5px;
        }
        
        /* Beverage Section */

        .beverage-radio {
        display: inline-block;
        margin: 10px;
        cursor: pointer;
      }

        .beverage-radio input[type="radio"] {
            display: none;
        }

        .beverage-radio .beverage-option {
            border: 2px solid transparent;
            padding: 10px;
            border-radius: 10px;
            text-align: center;
            transition: 0.3s;
        }

        .beverage-radio input[type="radio"]:checked + .beverage-option {
            border-color: var(--dark-gold);
            background-color:rgb(81, 222, 16);
        }

        .beverage-option img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            margin-bottom: 5px;
        }


       .beverage-section {
            margin: 30px 0;
        }
        .choice-button {
          animation: blink 1s infinite;
        }
        
        /* Animation keyframes */
        @keyframes blink {
          0%, 100% {
            opacity: 1;
          }
          50% {
            opacity: 0.3;
          }
        }

        
        .category-title {
            background-color: #f9f9f9;
            color: var(--dark-gold);
            padding: 12px 20px;
            font-weight: 600;
            margin-bottom: 20px;
            border-radius: 8px;
            text-align: center;
            font-family: 'Playfair Display', serif;
            font-size: 1.1rem;
            border-bottom: 2px solid var(--gold);
        }
        
        .beverage-options {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            margin-bottom: 25px;
        }
        
        .beverage-option {
            border: 2px solid rgba(212, 175, 55, 0.3);
            border-radius: 12px;
            padding: 15px 10px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            background-color: white;
            box-shadow: 0 4px 10px var(--shadow);
        }
        
        .beverage-option:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 15px var(--shadow);
            border-color: var(--gold);
        }
        
        .beverage-option img {
            height: 80px;
            object-fit: contain;
            margin-bottom: 10px;
            transition: transform 0.3s ease;
        }
        
        .beverage-option:hover img {
            transform: scale(1.05);
        }
        
        .beverage-name {
            margin-top: 10px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-size: 0.9rem;
        }
        
    
        .check-mark {
            position: absolute;
            top: 6px;
            left: 6px;
            background-color: #28a745;
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            font-size: 12px;
            display: none;
            justify-content: center;
            align-items: center;
        }
        
        .beverage-option.selected .check-mark {
            visibility: visible;
            animation: scaleIn 0.3s ease;
        }

        
        .beverage-radio input[type="radio"]:checked + .beverage-option {
            border-color: #28a745;
            background-color: #e6f8ec;
        }

        /* Icône de check verte */


        .beverage-option .check-mark i {
            font-size: 10px;
        }

        .beverage-radio input[type="radio"]:checked + .beverage-option .check-mark {
            display: flex;
        }


        
        /* Submit Button */
        .submit-btn {
            display: block;
            background: linear-gradient(to right, #2ecc71, #27ae60);
            color: white;
            width: 100%;
            max-width: 300px;
            padding: 15px;
            border: none;
            border-radius: 50px;
            font-weight: 600;
            text-transform: uppercase;
            cursor: pointer;
            transition: all 0.3s ease;
            margin: 30px auto;
            letter-spacing: 1px;
            box-shadow: 0 4px 12px rgba(46, 204, 113, 0.3);
        }
        
        .submit-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 15px rgba(46, 204, 113, 0.4);
        }
        
        /* Footer */
        footer {
            background: linear-gradient(to right, #333, #555);
            color: white;
            text-align: center;
            padding: 20px;
            font-size: 0.9rem;
            margin-top: 40px;
            width: 100%;
        }
        
        /* Animations */
        @keyframes float {
            0% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-10px) rotate(5deg); }
            100% { transform: translateY(0px) rotate(0deg); }
        }
        
        @keyframes float2 {
            0% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-15px) rotate(-5deg); }
            100% { transform: translateY(0px) rotate(0deg); }
        }
        
        @keyframes scaleIn {
            0% { transform: scale(0); }
            70% { transform: scale(1.2); }
            100% { transform: scale(1); }
        }
        
        .heart-1 {
            animation: float 4s ease-in-out infinite;
        }
        
        .heart-2 {
            animation: float2 5s ease-in-out infinite;
        }
        
        .heart-3 {
            animation: float 6s ease-in-out infinite;
            animation-delay: 1s;
        }
        
        /* Responsive Styles */
        @media (max-width: 576px) {
            .main-content {
                padding: 20px 15px;
                margin: 15px;
            }
            
            .logo-invitation {
                width: 30px;
                height: 30px;
            }
            
            .conteneur-logo {
                width: 50px;
                height: 50px;
                padding: 8px;
            }
            
            .title {
                font-size: 1.2rem;
            }
            
            .couple-names {
                font-size: 1.8rem;
            }
            
            .guest-name {
                font-size: 1.2rem;
            }
            
            .invitation-text {
                font-size: 1rem;
            }
            
            .section-title {
                font-size: 1rem;
                padding: 10px 15px;
            }
            
            .beverage-options {
                grid-template-columns: 1fr 1fr;
                gap: 10px;
            }
            
            .beverage-option {
                padding: 10px;
            }
            
            .beverage-name {
                font-size: 0.8rem;
            }
            
            .carousel-item img {
                height: 400px;
            }
            
            .download-btn, .submit-btn {
                padding: 12px;
                font-size: 0.85rem;
            }
        }
        
        @media (min-width: 577px) and (max-width: 767px) {
            .main-content {
                margin: 20px;
            }
            
            .couple-names {
                font-size: 2.2rem;
            }
        }
        
        @media (min-width: 768px) {
            .logo-invitation {
                width: 45px;
                height: 45px;
            }
            
            .conteneur-logo {
                width: 70px;
                height: 70px;
            }
            
            .title {
                font-size: 1.5rem;
            }
            
            .main-content {
                padding: 40px 30px;
            }
            
            .section-title {
                margin: 40px -30px 30px;
            }
            
            .beverage-options {
                grid-template-columns: repeat(4, 1fr);
            }
            
            .carousel-item img {
                height: 400px;
            }
        }
        
        @media (min-width: 992px) {
            .couple-names {
                font-size: 3rem;
            }
            
            .play-button {
                width: 80px;
                height: 80px;
            }
            
            .play-button i {
                font-size: 32px;
            }
        }
         .icon-container {
            position: relative;
            display: inline-block;
            cursor: pointer;
            }

            .hover-list {
            display: none;
            position: absolute;
            top: 120%;
            left: 50%;
            transform: translateX(-50%);
            background: white;
            border: 1px solid #ccc;
            padding: 8px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            z-index: 10;
            }

            .hover-list ul {
            list-style: none;
            margin: 0;
            padding: 0;
            }

            .hover-list li {
            padding: 4px 8px;
            white-space: nowrap;
            }

            .hover-list li:hover {
            background: #f0f0f0;
            }

            .icon-container:hover .hover-list {
            display: block;
            }
            .qr-modal {
            display: none;
            position: fixed;
            z-index: 9999;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.85);
            justify-content: center;
            align-items: center;
            }

            .qr-modal img {
            max-width: 95%;
            max-height: 95%;
            box-shadow: 0 0 25px white;
            border: 4px solid white;
            border-radius: 10px;
            transition: transform 0.3s ease;
            }

            .qr-modal.show {
            display: flex;
            animation: fadeIn 0.3s ease-in-out;
            }

            @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
            }

    </style>
</head>
        <?php
        $openModal = isset($_GET['openModal']);
        ?>

        <script>
            /*
        document.addEventListener("DOMContentLoaded", function() {
            <?php if ($openModal): ?>
                var myModal = new bootstrap.Modal(document.getElementById('exampleModal'));
                myModal.show();
            <?php endif; ?>
        });
        */
        </script>


       <script>
            window.addEventListener("load", () => {
                const popup = "<?= $popup ?>";

                if (popup === "succes") {
                    let modalSucces = new bootstrap.Modal(document.getElementById("modalSucces"));
                    let modalChoix  = new bootstrap.Modal(document.getElementById("exampleModal"));

                    // Quand la modale succès se ferme -> ouvrir la modale choix boisson
                    document.getElementById("modalSucces").addEventListener("hidden.bs.modal", function () {
                        modalChoix.show();
                    });

                    modalSucces.show();
                } else if (popup === "erreur_selection") {
                    new bootstrap.Modal(document.getElementById("modalErreurSelection")).show();
                } else if (popup === "erreur_exception") {
                    new bootstrap.Modal(document.getElementById("modalErreurException")).show();
                }
            });
       </script>


        

<body>
    <!-- Header -->
    <header class="header">
        <div class="row">
            <div class="col-sm-9">
                <div class="logo-title">
                    <div class="conteneur-logo">
                        <img src="images/logo.png" alt="Logo du site" class="logo-invitation">
                    </div>
                    <h1 class="title">ATECH LIBALA</h1>
                </div>
            </div>
            <div class="col-sm-3 mt-3">
                    <!--<div class="icon-container">
                        <i class="fas fa-gift fa-2x"></i>
                        <div class="hover-list">
                        <ul>
                            <li>Offre spéciale</li>
                            <li>Code promo</li>
                            <li>Carte cadeau</li>
                        </ul>
                        </div>
                    </div>-->
            </div>
        </div>
    </header><br><br><br>
    
    <!-- Main Content -->
    <div class="main-content">
        <!-- Animated Hearts Container -->
        <div id="hearts-container" class="hearts-container"></div>
        
        <!-- Video Section -->
        <div class="video-container">
         <?php 

                $videos = afficherVideoEvenement($organisateur);
                if($videos) {
                    foreach ($videos as $key => $video) {
                        $activeClass = ($key === 0) ? 'active' : '';
                        echo '
                        <div class="video-item '.$activeClass.'">
                            <video autoplay loop playsinline class="wedding-video" onloadedmetadata="setVideoOrientation(this)">
                                <source src="' . htmlspecialchars($video['url_media']) . '" type="video/mp4">
                                Votre navigateur ne supporte pas la lecture de vidéos.
                            </video>

                            <div class="video-overlay">
                                <div class="play-button" onclick="togglePlay(this)">
                                    <i class="fas fa-play"></i>
                                </div>
                            </div>
                        </div>';
                    }
                } else {
                    echo '<div class="video-placeholder">
                            <div class="text-center video-message">
                                <i class="fas fa-film fa-3x mb-3 text-gold"></i>
                                <p>Aucune vidéo disponible pour le moment.</p>
                            </div>
                        </div>';
                }
                ?>
</div>
       
        
        <!-- Couple Names -->
        <div class="couple-names-wrapper">
            <div class="couple-names-bg"></div>
            <h2 class="couple-names" id="invitation">
                <?php 
                $maries = afficherMaries($organisateur);
                echo $maries['mari'];
                echo " & ";
                echo $maries['femme']; 
                ?>
            </h2>
        </div>
        
    <div id="invitation-to-pdf">
        <!-- Invitation Section -->
        <div class="section-title">Invitation</div>
        
        <div class="guest-name" id="invite"> 
            <?php
            echo $_SESSION['appellation']." ".$_SESSION['invite_prenom']." ".$_SESSION['invite_nom'];
            ?>
        </div>
        
        <p class="invitation-text serif-font">
            Nous sommes heureux de vous inviter à célébrer notre union
        </p>
        
        <div class="invitation-details">
            <?php
            $data_even = readEvenement($organisateur);

            // Initialisation par défaut
            $date_even = '';
            $heure_lieu_civile = '';
            $heure_lieu_religieuse = '';
            $heure_lieu_reception = '';

            $data_even = readEvenement($organisateur);
            foreach ($data_even as $even) {
                $date_even = $even['date_mariage'];
                $heure_lieu_civile = $even['heure_lieu_civile'];
                $heure_lieu_religieuse = $even['heure_lieu_Religieuse'];
                $heure_lieu_reception = $even['heure_lieu_reception'];
            }
            ?>
            <ul class="list-unstyled text-center serif-font">
                <li><i class="fas fa-calendar-alt me-2"></i>Programme de la journée: du <?php echo "<h3>" . date('d-m-y', strtotime($date_even)). "</h3>"; ?></li>
                <li><i class="fas fa-building me-2"></i>Cérémonie civile : <?php echo htmlspecialchars($heure_lieu_civile); ?></li>
                <li><i class="fas fa-home me-2"></i>Cérémonie religieuse : <?php echo htmlspecialchars($heure_lieu_religieuse); ?></li>
                <li><i class="fas fa-glass-cheers me-2"></i>Réception : <?php echo htmlspecialchars($heure_lieu_reception); ?></li>
            </ul>
        </div>
        
        <p class="invitation-text serif-font">
            Nous serions honorés de votre présence à cette journée mémorable
        </p>
        
        <!-- QR Code -->
        <div class="qr-code" id="qrcode">
                <?php
                    $invite_nom = strtoupper($_SESSION['invite_nom']);
                    $invite_prenom = strtoupper($_SESSION['invite_prenom']);
                    $code_evenement = $_SESSION['code_evenement'];

                    $qrFilename = "invite_" . $invite_prenom . ' ' . $invite_nom . ".png";
                    $qrPath = "qrcodes/$code_evenement/$qrFilename";

                    if (file_exists(__DIR__ . '/' . $qrPath)) {
                        echo '<img src="' . $qrPath . '" alt="QR Code d\'invitation" id="qrImage" style="cursor:pointer;">';
                    } else {
                        echo "<p>QR code introuvable. Veuillez contacter l’organisateur.</p>";
                    }
                ?>
                <p class="qr-note">Ceci est votre code d'accès à la salle (présenter aux hôtesses svp)</p>
        </div>

<!-- Modale pleine écran pour le QR -->
<div id="qrModal" class="qr-modal" onclick="closeModal()">
    <img id="modalQrImg" src="" alt="QR Code plein écran">
</div>

        <!-- Download Button -->
        <a href="#" class="download-btn" id="download-invitation">
            <i class="fas fa-download me-2"></i>Télécharger invitation
        </a>
        <script>
            
            document.getElementById('download-invitation').addEventListener('click', function (e) {
                e.preventDefault();

                const qrImage = document.getElementById('qrImage');

                if (!qrImage) {
                    alert("QR code non trouvé.");
                    return;
                }

                // Créer un canvas pour convertir l'image en base64
                const canvas = document.createElement('canvas');
                const context = canvas.getContext('2d');
                canvas.width = qrImage.naturalWidth;
                canvas.height = qrImage.naturalHeight;
                context.drawImage(qrImage, 0, 0);

                const imgData = canvas.toDataURL('image/png');

                // Générer le PDF avec jsPDF
                const { jsPDF } = window.jspdf;
                const doc = new jsPDF();

                // Ajouter l'image au centre du PDF
                const pdfWidth = doc.internal.pageSize.getWidth();
                const pdfHeight = doc.internal.pageSize.getHeight();
                const imgWidth = 120;
                const imgHeight = 120;

                const x = (pdfWidth - imgWidth) / 2;
                const y = 40;

                doc.setFontSize(14);
                doc.text("Invitation du Mariage", pdfWidth / 2, 30, { align: 'center' });
                doc.addImage(imgData, 'PNG', x, y, imgWidth, imgHeight);
                doc.text("Veuillez présenter ce QR Code à l'entrée.", pdfWidth / 2, y + imgHeight + 20, { align: 'center' });

                // Nom du fichier
                const filename = qrImage.getAttribute("src").split("/").pop().replace(".png", ".pdf");

                doc.save(filename);
            });
        </script>

        <!-- Gallery as Bootstrap Carousel -->
        <div class="section-title">Gallérie photos</div>
        
        <?php
        $photos = afficherMediasPhoto($organisateur);
        if($photos) {
            // Création du carousel
            echo '<div id="photoCarousel" class="carousel slide" data-bs-ride="carousel">';
            
            // Création des indicateurs
            echo '<div class="carousel-indicators">';
            foreach($photos as $index => $photo) {
                $active = ($index === 0) ? 'active' : '';
                echo '<button type="button" data-bs-target="#photoCarousel" data-bs-slide-to="'.$index.'" class="'.$active.'" aria-current="'.($index === 0 ? 'true' : 'false').'" aria-label="Slide '.($index+1).'"></button>';
            }
            echo '</div>';
            
            // Création des items du carousel
            echo '<div class="carousel-inner">';
            foreach($photos as $index => $photo) {
                $active = ($index === 0) ? 'active' : '';
                echo '<div class="carousel-item '.$active.'">';
                echo '<img src="'.$photo['url_media'].'" class="d-block w-100 gallery-img" alt="photo mariés">';
                echo '</div>';
            }
            echo '</div>';
            
            // Boutons de navigation
            echo '<button class="carousel-control-prev" type="button" data-bs-target="#photoCarousel" data-bs-slide="prev">';
            echo '<span class="carousel-control-prev-icon" aria-hidden="true"></span>';
            echo '<span class="visually-hidden">Précédent</span>';
            echo '</button>';
            echo '<button class="carousel-control-next" type="button" data-bs-target="#photoCarousel" data-bs-slide="next">';
            echo '<span class="carousel-control-next-icon" aria-hidden="true"></span>';
            echo '<span class="visually-hidden">Suivant</span>';
            echo '</button>';
            echo '</div>';
        }
        
        
        ?>
        <!-- Modale pleine écran pour les images de la galerie -->
            <div id="galleryModal" class="qr-modal" onclick="closeGalleryModal()">
                <img id="modalGalleryImg" src="" alt="Image en grand">
            </div>

        
        <!-- Beverage Section -->
        <div class="section-title" id="boissons">
            Boissons <span class="ms-2">
            <?php
                // Récupération des données
                $nbre_reel_invites = recupererNbInvites($id_invite);
                $nbre_choix = compterChoix($id_invite);
                $disabled_val_botton = "";
                $toast_message = "";
                $toast_class = ""; // Pour le style du toast (success, warning, danger)

                if ($nbre_reel_invites === null || $nbre_choix === null) {
                    $toast_message = "Erreur de chargement";
                    $toast_class = "danger";
                } else {
                    $nbre_reel_invites = $nbre_reel_invites['nb_reel'];
                    $nbre_choix = $nbre_choix['nb_choix'];
                    
                    if ($nbre_choix < $nbre_reel_invites) {
                        $disabled_val_botton = "";
                        $nb_choix_afaire = $nbre_reel_invites - $nbre_choix;
                        $toast_message = "Vous avez $nb_choix_afaire choix boisson à faire";
                        $toast_class = "success";
                    } else if ($nbre_choix == $nbre_reel_invites) {
                        $disabled_val_botton = "disabled";
                        $nb_choix_afaire = 0;
                        $toast_message = "Tous vos choix boisson sont faits";
                        $toast_class = "success";
                    } /*else {
                        $toast_message = "Choix en trop";
                        $toast_class = "danger";
                    }*/
                }

                // Générer un ID unique pour le toast
                $toast_id = "status-toast-" . uniqid();
                ?>

            </span>
        </div>

        <form method="POST" action="invitation1.php">

                        <div class="modal fade " id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-scrollable modal-fullscreen-md-down modal-lg">
                                <div class="modal-content h-100">
                                <div class="modal-header">
                                    <h1 class="modal-title fs-5" id="exampleModalLabel">CHOISIR VOTRE BOISSON</h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body overflow-auto" style="max-height: 70vh;overflow-x: hidden;">
                                    <div class="beverage-section">

                            <!-- Boissons Alcooliques -->
                            <div class="beverage-category" id="boissons">
                                <div class="category-title">
                                    <i class="fas fa-beer me-2"></i>BOISSONS ALCOOLIQUES
                                </div>
                                <div class="beverage-options">
                                    <?php
                                    global $pdo;
                                    $sql = "SELECT 
                                        boisson.urlimg, 
                                        boisson.type_boisson AS tb, 
                                        boisson.nom_boisson, 
                                        boisson_evenement.id AS id_boisson_event
                                        FROM 
                                            boisson_evenement 
                                        INNER JOIN 
                                            boisson ON boisson_evenement.id_boisson = boisson.id 
                                        WHERE 
                                            boisson_evenement.creer_par = $organisateur 
                                            AND (boisson.type_boisson = 'bière' OR boisson.type_boisson = 'liqueur')";
                                    
                                    $stmt = $pdo->prepare($sql);
                                    $stmt->execute();
                                    $boissons = $stmt->fetchAll(PDO::FETCH_ASSOC);

                                    if ($boissons) {
                                        foreach ($boissons as $boisson) {
                                            echo '<label class="beverage-radio">';
                                            echo '  <input type="radio" name="boisson_selection" value="' . htmlspecialchars($boisson['id_boisson_event']) . '">';
                                            echo '  <div class="beverage-option">';
                                            echo '      <div class="check-mark"><i class="fas fa-check"></i></div>';
                                            echo '      <img src="' . htmlspecialchars($boisson['urlimg']) . '" alt="' . htmlspecialchars($boisson['nom_boisson']) . '">';
                                            echo '      <div class="beverage-name">' . htmlspecialchars($boisson['nom_boisson']) . '</div>';
                                            echo '  </div>';
                                            echo '</label>';

                                        }
                                    } else {
                                        echo "<div class='alert alert-danger mt-1'>Aucune boisson trouvée.</div>";
                                    }
                                    ?>
                                </div>
                            </div>

                            <!-- Boissons Non-Alcooliques -->
                            <div class="beverage-category">
                                <div class="category-title">
                                    <i class="fas fa-glass-water me-2"></i>BOISSONS NON ALCOOLIQUES
                                </div>
                                <div class="beverage-options">
                                    <?php
                                    $sql = "SELECT 
                                        boisson.urlimg, 
                                        boisson.type_boisson AS tb, 
                                        boisson.nom_boisson, 
                                        boisson_evenement.id AS bei 
                                        FROM 
                                            boisson_evenement 
                                        INNER JOIN 
                                            boisson ON boisson_evenement.id_boisson = boisson.id 
                                        WHERE 
                                            boisson_evenement.creer_par = $organisateur 
                                            AND boisson.type_boisson = 'sucré'";

                                    $stmt = $pdo->prepare($sql);
                                    $stmt->execute();
                                    $boissons = $stmt->fetchAll(PDO::FETCH_ASSOC);

                                    if ($boissons) {
                                        foreach ($boissons as $boisson) {
                                            echo '<label class="beverage-radio">';
                                            echo '  <input type="radio" name="boisson_selection" value="' . htmlspecialchars($boisson['bei']) . '">';
                                            echo '  <div class="beverage-option">';
                                            echo '      <div class="check-mark"><i class="fas fa-check"></i></div>';
                                            echo '      <img src="' . htmlspecialchars($boisson['urlimg']) . '" alt="' . htmlspecialchars($boisson['nom_boisson']) . '">';
                                            echo '      <div class="beverage-name">' . htmlspecialchars($boisson['nom_boisson']) . '</div>';
                                            echo '  </div>';
                                            echo '</label>';

                                        }
                                    } else {
                                        echo "<div class='alert alert-danger mt-1'>Aucune boisson trouvée.</div>";
                                    }
                                    ?>
                                </div>
                            </div>

                            <!-- Submit Button -->
                            <!-- desacctiver le bouton de validation 
                            <button type="submit" class="submit-btn btn btn-lg disabled" id="validate-selection"> 
                            -->


            </div>
                                </div>
                                <div class="modal-footer">
                                    <button 
                                        type="submit" 
                                        class="submit-btn btn btn-lg <?php echo $disabled_val_botton; ?>" 
                                        name="valider_choix" 
                                        id="validate-selection" 
                                        <?php if ($disabled_val_botton == 'disabled') echo 'disabled'; ?>
                                    >
                                        <span id="btn-text"><i class="fas fa-check-circle me-2"></i>Valider mon choix</span>
                                        <span id="btn-spinner" class="spinner-border spinner-border-sm d-none ms-2" role="status" aria-hidden="true"></span>
                                    </button>

                                </div>
                                </div>
                            </div>
                            </div>

           <!-- NOURRITURE -->
            <div class="row align-items-center justify-content-center">
                <div class="col-md-6 text-center mb-4">
                   <button type="button" class="choice-button" data-bs-toggle="modal" data-bs-target="#exampleModal" data-bs-whatever="@mdo">CHOISIR LA BOISSON</button>                   
                </div>
            </div>
                        
                                <!-- Structure HTML du toast -->
                            <div class="position-fixed bottom-0 end-0 p-3 center" style="z-index: 11; width:100%">
                                    <div id="<?php echo $toast_id; ?>" class="toast align-items-center text-white bg-<?php echo $toast_class; ?>" role="alert" aria-live="assertive" aria-atomic="true">
                                        <div class="d-flex">
                                            <div class="toast-body">
                                                <?php echo $toast_message; ?>
                                            </div>
                                            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                                        </div>
                                    </div>
                                </div>
                            </div>

        </form>
</div>

<!-- MODALE : Succès -->
<div class="modal fade" id="modalSucces" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content text-center p-3 bg-success-subtle rounded-4 shadow-lg">
      <h5 class="modal-title text-success">Succès</h5>
        <p class="mb-0">Votre choix de boisson a été enregistré avec succès !</p>
        <P class="mb-0">Il vous reste <?php echo "".$nb_choix_afaire ?> Choix à faire</P>
    </div>
  </div>
</div>

<!-- MODALE : Aucune boisson sélectionnée -->
<div class="modal fade" id="modalErreurSelection" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content text-center p-3 bg-warning-subtle rounded-4 shadow-lg">
      <h5 class="modal-title text-warning">Attention</h5>
      <p class="mb-0">Veuillez sélectionner une boisson avant de valider.</p>
    </div>
  </div>
</div>

<!-- MODALE : Erreur d'enregistrement -->
<div class="modal fade" id="modalErreurException" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content text-center p-3 bg-danger-subtle rounded-4 shadow-lg">
      <h5 class="modal-title text-danger">Erreur</h5>
      <p class="mb-0">Une erreur est survenue lors de l'enregistrement. Veuillez réessayer.</p>
    </div>
  </div>
</div>
         
    <!-- Footer -->
    <footer>
        <p><i class="far fa-copyright me-1"></i>2025 - Antares-Technology | Tous droits réservés</p>
    </footer>

    <!-- Bootstrap 5 JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
     <!-- Bootstrap JS Bundle avec Popper -->
     <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
     <script>
        /*
        window.addEventListener("load", () => {
            const popup = "<?= $popup ?>";

            if (popup === "succes") {
            new bootstrap.Modal(document.getElementById("modalSucces")).show();
            } else if (popup === "erreur_selection") {
            new bootstrap.Modal(document.getElementById("modalErreurSelection")).show();
            } else if (popup === "erreur_exception") {
            new bootstrap.Modal(document.getElementById("modalErreurException")).show();
            }
        });
        */
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Create floating hearts - Beaucoup plus de cœurs
            function createHearts() {
                
                const heartsContainer = document.getElementById('hearts-container');
                const numberOfHearts = 15; // Augmenté à 30 cœurs
                const heartTypes = ["love","amour"];

                
                for (let i = 0; i < numberOfHearts; i++) {
                    const heart = document.createElement('div');
                    heart.classList.add('heart');
                    
                    // Ajouter des classes différentes pour varier les animations
                    const animClass = `heart-${Math.floor(Math.random() * 3) + 1}`;
                    heart.classList.add(animClass);
                    
                    // Utiliser différents types de cœurs
                    const heartType = heartTypes[Math.floor(Math.random() * heartTypes.length)];
                    heart.innerHTML = heartType;
                    
                    // Random position and size
                    const size = Math.random() * 1.5 + 0.5; // size between 0.5 and 2
                    heart.style.fontSize = `${size}rem`;
                    heart.style.left = `${Math.random() * 100}%`;
                    heart.style.top = `${Math.random() * 100}%`;
                    
                    // Random animation delay and duration
                    heart.style.animationDelay = `${Math.random() * 5}s`;
                    heart.style.animationDuration = `${Math.random() * 3 + 3}s`;
                    
                    // Random opacity
                    heart.style.opacity = Math.random() * 0.5 + 0.3;
                    
                    heartsContainer.appendChild(heart);
                }
            }
            
            createHearts();
            
            // Video play button
            /* Fonction pour contrôler la lecture des vidéos
function togglePlay(button) {
    const videoItem = button.closest('.video-item');
    const video = videoItem.querySelector('video');
    
    if (video.paused) {
        video.play();
        button.classList.add('playing');
        video.muted = false; // Désactiver le mode muet lors de la lecture
    } else {
        video.pause();
        button.classList.remove('playing');
    }
}
*/
// Ajouter cette fonction au DOMContentLoaded existant
            document.addEventListener('DOMContentLoaded', function() {
                // Code existant...
                
                // Gestion du redimensionnement pour la responsivité
                function setVideoOrientation(video) {
                    const videoItem = video.closest('.video-item');
                    if (!videoItem) return;
                
                    if (video.videoWidth < video.videoHeight) {
                        videoItem.classList.add('portrait');
                        videoItem.classList.remove('landscape');
                    } else {
                        videoItem.classList.add('landscape');
                        videoItem.classList.remove('portrait');
                    }
                }

                
                // Appeler une fois au chargement
                adjustVideoHeight();
                
                // Redimensionner à chaque changement de taille d'écran
                window.addEventListener('resize', adjustVideoHeight);
            });
            
        
            // Initialiser le carousel de Bootstrap
            var myCarousel = new bootstrap.Carousel(document.getElementById('coupleCarousel'), {
                interval: 5000,
                wrap: true
            });
        });

        // Fonction Pour le message de Toast
        document.addEventListener('DOMContentLoaded', function() {
        // Afficher le toast automatiquement au chargement de la page
        const statusToast = document.getElementById('<?php echo $toast_id; ?>');
        if (statusToast) {
            const toast = new bootstrap.Toast(statusToast, {
                autohide: true,
                delay: 5000 // Durée d'affichage en millisecondes (3 secondes)
            });
            toast.show();
        }
        
        // Appliquer l'état disabled au bouton si nécessaire
        const actionButton = document.getElementById('actionButton');
        if (actionButton && '<?php echo $disabled_val_botton; ?>' === 'disabled') {
            actionButton.setAttribute('disabled', 'disabled');
        }
    });


</script>

<!--JS POUR LA NOURRITURE -->


<style>
    :root {
        --primary-gold: #D4A64A;
        --light-gold: #F5E6B8;
        --dark-gold: #B8941F;
        --success-green: #28a745;
        --light-gray: #f8f9fa;
    }

        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
        }

        .choice-button {
            background: linear-gradient(45deg, var(--primary-gold), var(--dark-gold));
            border: none;
            padding: 20px 40px;
            font-size: 1rem;
            font-weight: bold;
            color: white;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(212, 166, 74, 0.3);
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .choice-button:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(212, 166, 74, 0.4);
            background: linear-gradient(45deg, var(--dark-gold), var(--primary-gold));
        }
        
        .qr-modal {
              display: none;
              position: fixed;
              z-index: 9999;
              left: 0;
              top: 0;
              width: 100%;
              height: 100%;
              background-color: rgba(0, 0, 0, 0.8);
              justify-content: center;
              align-items: center;
            }
            
            .qr-modal img {
              max-width: 90%;
              max-height: 90%;
              box-shadow: 0 0 30px gold;
              border: 5px solid white;
              border-radius: 15px;
              transition: transform 0.3s ease;
            }
            
            .qr-modal.show {
              display: flex;
              animation: fadeIn 0.3s ease-in-out;
            }
            
            @keyframes fadeIn {
              from {
                opacity: 0;
              }
              to {
                opacity: 1;
              }
            }

        
</style>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const qrImage = document.getElementById('qrImage');
    const modal = document.getElementById('qrModal');
    const modalImg = document.getElementById('modalQrImg');

    if (qrImage) {
        qrImage.addEventListener('click', function () {
            modalImg.src = this.src;
            modal.classList.add('show');
        });
    }
});

function closeModal() {
    document.getElementById('qrModal').classList.remove('show');
}
</script>


<script>
//visualiser les images de la carousselle
document.addEventListener('DOMContentLoaded', function () {
    const galleryImages = document.querySelectorAll('.gallery-img');
    const galleryModal = document.getElementById('galleryModal');
    const modalGalleryImg = document.getElementById('modalGalleryImg');

    galleryImages.forEach(img => {
        img.style.cursor = 'pointer';
        img.addEventListener('click', function () {
            modalGalleryImg.src = this.src;
            galleryModal.classList.add('show');
        });
    });
});

function closeGalleryModal() {
    document.getElementById('galleryModal').classList.remove('show');
}
</script>
<script>
    
    function toDataUrl(url) {
        return fetch(url)
            .then(response => response.blob())
            .then(blob => new Promise((resolve, reject) => {
                const reader = new FileReader();
                reader.onloadend = () => resolve(reader.result);
                reader.onerror = reject;
                reader.readAsDataURL(blob);
            }));
    }
</script>

</body>
</html>
