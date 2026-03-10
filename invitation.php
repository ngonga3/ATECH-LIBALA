<?php
   session_start();
   include 'TRAITEMENTS/fonctions.php';
   $organisateur = $_SESSION['organisateur'];
   

   ?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invitation de Mariage - Ngongo3 & Benedicte</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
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
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 15px var(--shadow);
            transition: all 0.3s ease;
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
            background-color: #000;
            padding: 10px;
            border-radius: 50%;
            margin-right: 15px;
            box-shadow: 0 4px 12px rgba(184, 134, 11, 0.2);
            transition: transform 0.3s ease;
        }
        
        .conteneur-logo:hover {
            transform: scale(1.05);
        }
        
        .logo-invitation {
            width: 40px;
            height: 40px;
        }
        
        .title {
            font-family: 'Playfair Display', serif;
            color: #000;
            margin: 0;
            text-transform: uppercase;
            font-weight: 700;
            letter-spacing: 1px;
        }
        
        .main-content {
            background-color: white;
            border-radius: 16px;
            box-shadow: 0 4px 20px var(--shadow);
            margin: 25px auto;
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
            padding-bottom: 56.25%; /* 16:9 Aspect Ratio */
            margin-bottom: 30px;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 8px 20px var(--shadow);
        }
        
        .video-container img {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        
        .video-container:hover img {
            transform: scale(1.03);
        }
        
        .play-button {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 70px;
            height: 70px;
            background-color: rgba(184, 134, 11, 0.8);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            z-index: 10;
            transition: all 0.3s ease;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }
        
        .play-button:hover {
            transform: translate(-50%, -50%) scale(1.1);
            background-color: var(--dark-gold);
        }
        
        .play-button i {
            color: white;
            font-size: 28px;
            margin-left: 5px;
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
            content: "❦";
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
            max-width: 180px;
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
            height: 300px;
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
        .beverage-section {
            margin: 30px 0;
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
        
        .beverage-option.selected {
            background-color: rgba(184, 134, 11, 0.1);
            border-color: var(--dark-gold);
            transform: translateY(-3px);
        }
        
        .check-mark {
            position: absolute;
            top: 10px;
            right: 10px;
            width: 24px;
            height: 24px;
            border-radius: 50%;
            background-color: #2ecc71;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            visibility: hidden;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
        }
        
        .beverage-option.selected .check-mark {
            visibility: visible;
            animation: scaleIn 0.3s ease;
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
                height: 200px;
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
                height: 350px;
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
    </style>
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="logo-title">
            <div class="conteneur-logo">
                <img src="images/logo.png" alt="Logo du site" class="logo-invitation">
            </div>
            <h1 class="title">ATECH_LIBALA</h1>
        </div>
    </header>
    
    <!-- Main Content -->
    <div class="main-content">
        <!-- Animated Hearts Container -->
        <div id="hearts-container" class="hearts-container"></div>
        
        <!-- Video Section -->
        <div class="video-container">
            <img src="images/Benoit 1.jpg" alt="Photo du couple" id="video-thumbnail">
            <div class="play-button" id="play-button">
                <i class="fas fa-play"></i>
            </div>
            <video id="video" style="width: 100%; height: 100%; display: none; position: absolute; top: 0; left: 0; object-fit: cover;" controls>
                <source src="images/Benoit 1.mp4" type="video/mp4">
            </video>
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
            <ul class="list-unstyled text-center serif-font">
                <li><i class="fas fa-calendar-alt me-2"></i>Programme de la journée:</li>
                <li><i class="fas fa-building me-2"></i>Cérémonie civile : 14h30 à l'Hôtel de Ville</li>
                <li><i class="fas fa-church me-2"></i>Cérémonie religieuse : 16h à l'église</li>
                <li><i class="fas fa-glass-cheers me-2"></i>Réception : 18h30 au Golf Resort</li>
            </ul>
        </div>
        
        <p class="invitation-text serif-font">
            Nous serions honorés de votre présence à cette journée mémorable
        </p>
        
        <!-- QR Code -->
        <div class="qr-code" id="qrcode">
            <img src="images/qr.PNG" alt="QR Code">
            <p class="qr-note">Ceci est votre code d'accès à la salle (présenter aux hôtesses svp)</p>
        </div>
        
        <!-- Download Button -->
        <a href="#" class="download-btn" id="download-invitation">
            <i class="fas fa-download me-2"></i>Télécharger invitation
        </a>
        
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
                echo '<img src="'.$photo['url_media'].'" class="d-block w-100" alt="photo mariés">';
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
        
        <!-- Beverage Section -->
        <div class="section-title" id="boissons">Boisson <span class="ms-2">(vous avez : 2 choix)</span></div>
        
        <div class="beverage-section">
            <!-- Alcoholic Beverages -->
            <div class="beverage-category">
                <div class="category-title">
                    <i class="fas fa-beer me-2"></i>BOISSONS ALCOOLIQUES
                </div>

                <div class="beverage-options">
                    <div class="beverage-option" data-type="beer" data-name="CASTEL">
                        <div class="check-mark"><i class="fas fa-check"></i></div>
                        <img src="boissons/castel.png" alt="CASTEL">
                        <div class="beverage-name">CASTEL</div>
                    </div>
                </div>
            </div>

            <!-- Non-Alcoholic Beverages -->
            <div class="beverage-category">
                <div class="category-title">
                    <i class="fas fa-glass-water me-2"></i>BOISSONS NON ALCOOLIQUES
                </div>
                <div class="beverage-options">
                    <div class="beverage-option" data-type="soft" data-name="SPRITE">
                        <div class="check-mark"><i class="fas fa-check"></i></div>
                        <img src="boissons/Sprite.png" alt="SPRITE">
                        <div class="beverage-name">SPRITE</div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Submit Button -->
        <button class="submit-btn" id="validate-selection">
            <i class="fas fa-check-circle me-2"></i>Valider ma sélection
        </button>
    </div>
    
    <!-- Footer -->
    <footer>
        <p><i class="far fa-copyright me-1"></i>2025 - Antares-Technology | Tous droits réservés</p>
    </footer>
    
    <!-- Bootstrap 5 JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Create floating hearts - Beaucoup plus de cœurs
            function createHearts() {
                const heartsContainer = document.getElementById('hearts-container');
                const numberOfHearts = 30; // Augmenté à 30 cœurs
                const heartTypes = ['❤'];
               // const heartTypes = ['❤', '💕', '💗', '💓', '💖'];
                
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
            const playButton = document.getElementById('play-button');
            const videoThumbnail = document.getElementById('video-thumbnail');
            
            playButton.addEventListener('click', function() {
                // In a real implementation, you would replace the thumbnail with a video
                // For this example, we'll just show an alert
                alert('La vidéo commencerait à jouer ici!');
            });
            
            // Beverage selection
            const beverageOptions = document.querySelectorAll('.beverage-option');
            
            beverageOptions.forEach(option => {
                option.addEventListener('click', function() {
                    const type = this.getAttribute('data-type');
                    
                    // Deselect all options of the same type
                    document.querySelectorAll(`.beverage-option[data-type="${type}"]`).forEach(opt => {
                        opt.classList.remove('selected');
                    });
                    
                    // Select this option
                    this.classList.add('selected');
                });
            });
            
            // Validate button
            const validateBtn = document.getElementById('validate-selection');
            
            validateBtn.addEventListener('click', function() {
                const selectedBeer = document.querySelector('.beverage-option[data-type="beer"].selected');
                const selectedSoft = document.querySelector('.beverage-option[data-type="soft"].selected');
                
                let message = 'Votre sélection: ';
                
                if (selectedBeer) {
                    message += `\nBière: ${selectedBeer.getAttribute('data-name')}`;
                } else {
                    message += '\nAucune bière sélectionnée';
                }
                
                if (selectedSoft) {
                    message += `\nBoisson: ${selectedSoft.getAttribute('data-name')}`;
                } else {
                    message += '\nAucune boisson sucrée sélectionnée';
                }
                
                alert(message + '\n\nVotre choix a été enregistré!');
            });
            
            // Download invitation
            const downloadBtn = document.getElementById('download-invitation');
            
            downloadBtn.addEventListener('click', function(e) {
                e.preventDefault();
                alert('L\'invitation serait téléchargée ici!');
            });
            
            // Initialiser le carousel de Bootstrap
            var myCarousel = new bootstrap.Carousel(document.getElementById('coupleCarousel'), {
                interval: 5000,
                wrap: true
            });
        });
    </script>
</body>
</html>