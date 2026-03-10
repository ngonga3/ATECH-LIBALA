<?php
session_start();
include 'TRAITEMENTS/fonctions.php';

$msg_erreur = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['envoyer'])) {
    $telephone = $_POST['telephone'];
    $_SESSION['telephone'] = $telephone;

    $sql = "SELECT 
            invites.id, 
            invites.nom, 
            invites.prenom, 
            invites.telephone, 
            evenement.prenom_mari, 
            evenement.prenom_femme, 
            invites.nb_reel, 
            invites.appellation, 
            invites.creer_par, 
            evenement.code_even
        from invites
        join evenement on invites.creer_par = evenement.creer_par
        where invites.telephone = :telephone";
    
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':telephone', $telephone);
    $stmt->execute();
    $invites = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $nbInvites = count($invites);

    if ($nbInvites > 0) {
        // Si plusieurs événements, rediriger vers la page de sélection
        if ($nbInvites > 1) {
            $_SESSION['invites_multi'] = $invites; // stocke tous les événements dans une seule session
            echo "<script>window.location.href = 'loader.html?redirect=transit.php';</script>";
        } else {
            $invite = $invites[0]; // un seul événement

            $_SESSION['organ'] = $invite['creer_par'];
            $_SESSION['invite_id'] = $invite['id'];
            $_SESSION['invite_nom'] = $invite['nom'];
            $_SESSION['invite_prenom'] = $invite['prenom'];
            $_SESSION['invite_telephone'] = $invite['telephone'];
            $_SESSION['nbre_reel'] = $invite['nb_reel'];
            $_SESSION['appellation'] = $invite['appellation'];
            $_SESSION['code_evenement'] = $invite['code_even'];

            confirmerInvite($invite['id'], $invite['creer_par'], $invite['nb_reel']);

            echo "<script>window.location.href = 'loader.html?redirect=invitation1.php';</script>";
        }
        exit();
    } else {
        $msg_erreur = "Ce numéro n'est pas enregistré, réessayez...";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Libala Tech - Connexion</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Arial', sans-serif;
        }
        
        html, body {
            height: 100%;
            overflow: hidden; /* Prevent scrolling */
        }
        
        body {
            background-color: #ffffff;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            padding: 20px;
            position: relative;
        }
        
        .container {
            width: 100%;
            max-width: 400px;
            text-align: center;
            margin: auto;
            position: relative;
            z-index: 2;
        }
        
        .logo {
            width: 180px;
            height: auto;
            margin: 0 auto 20px;
        }
        
        h1 {
            color: #D4AF37;
            font-size: 28px;
            margin-bottom: 30px;
            font-weight: bold;
        }
        
        .input-field {
            width: 100%;
            padding: 15px;
            margin-bottom: 20px;
            border: 2px solid #D4AF37;
            border-radius: 6px;
            font-size: 16px;
            outline: none;
        }
        
        .input-field::placeholder {
            color: #888;
        }
        
        .btn-connexion {
            width: 100%;
            padding: 15px;
            background-color: #D4AF37;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        
        .btn-connexion:hover {
            background-color: #C8A932;
        }
        
        .footer {
            text-align: center;
            color: #888;
            font-size: 14px;
            padding: 20px 0;
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            z-index: 2;
        }
        
        .hearts-container {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 1;
            overflow: hidden;
        }
        
        .heart {
            position: absolute;
            width: 10px;
            height: 10px;
            background-color: rgba(153, 0, 0, 0.2);
            transform: rotate(45deg);
            opacity: 0;
            animation: float-heart linear infinite;
        }
        
        .heart:before,
        .heart:after {
            content: '';
            position: absolute;
            width: 10px;
            height: 10px;
            background-color: rgba(153, 0, 0, 0.2);
            border-radius: 50%;
        }
        
        .heart:before {
            top: -5px;
            left: 0;
        }
        
        .heart:after {
            top: 0;
            left: -5px;
        }
        
        @keyframes float-heart {
            0% {
                transform: rotate(45deg) translateY(0) scale(0.8);
                opacity: 0;
            }
            10% {
                opacity: 0.8;
            }
            90% {
                opacity: 0.4;
            }
            100% {
                transform: rotate(45deg) translateY(-100vh) scale(1.2);
                opacity: 0;
            }
        }
        
        @media (max-width: 480px) {
            .input-field{
                width: 100%;
                height: 30px;
                padding: 15px;
                margin-bottom: 20px;
                border: 2px solid #D4AF37;
                border-radius: 6px;
                font-size: 16px;
                outline: none;
                box-sizing: border-box;
            }
            .logo {
                width: 150px;
                padding-bottom: 5px;
                margin: 0;
            }
            
            h1 {
                font-size: 20px;
            }
            
            .container {
                max-width: 320px;
            }
            .btn-connexion {
            width: 100%;
            height:40px;
            padding: 10px;
            background-color: #D4AF37;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        .error-message{
            color: red;
            font-size: 12px;
            font-weight: light bold;
            margin-bottom: 15px;
            animation: shake 0.5s;
        }
           
        }


        .error-message {
            color: red;
            font-weight: bold;
            margin-bottom: 15px;
            animation: shake 0.5s;
        }

        @keyframes shake {
            0% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            50% { transform: translateX(5px); }
            75% { transform: translateX(-5px); }
            100% { transform: translateX(0); }
        }

    </style>
</head>
<body>
    <div class="hearts-container" id="hearts-container"></div>
    
    <div class="container">
        <!-- Using a placeholder image since we can't directly reference the uploaded image -->
        <img src="images/logo.png" alt="Libala Tech Logo" class="logo">
        
        <!--<h2 style="color: #D4AF37; margin-bottom: 10px; font-size: 22px;">LIBALA TECH</h2>-->
        <h1>CONNEXION</h1>
        <?php if (!empty($msg_erreur)) : ?>
        <p class="error-message"><?php echo $msg_erreur; ?></p>
        <?php endif; ?>

        <form action="invites_login.php" method="POST">
            <input type="text" class="input-field" placeholder="Numéro de téléphone" required name="telephone">
            <input type="submit" name="envoyer" class="btn-connexion" value="CONNEXION">
            
        </form>
    </div>


    
    <div class="footer">
        © 2025 - Antares Technology
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const container = document.getElementById('hearts-container');
            const colors = ['rgba(153, 0, 0, 0.2)', 'rgba(212, 175, 55, 0.2)']; // Red and gold hearts
            
            // Create hearts
            function createHearts() {
                const screenWidth = window.innerWidth;
                
                // Create a new heart
                const heart = document.createElement('div');
                heart.classList.add('heart');
                
                // Random size
                const size = Math.random() * 15 + 5;
                heart.style.width = `${size}px`;
                heart.style.height = `${size}px`;
                
                // Random position
                const leftPos = Math.random() * screenWidth;
                heart.style.left = `${leftPos}px`;
                heart.style.bottom = '-20px';
                
                // Random color
                const color = colors[Math.floor(Math.random() * colors.length)];
                heart.style.backgroundColor = color;
                heart.style.setProperty('--heart-color', color);
                
                // Random animation duration
                const duration = Math.random() * 10 + 10;
                heart.style.animationDuration = `${duration}s`;
                
                // Apply the same color to before and after pseudo-elements
                const style = document.createElement('style');
                const id = `heart-${Date.now()}-${Math.random().toString(36).substr(2, 9)}`;
                heart.id = id;
                style.innerHTML = `
                    #${id}:before, #${id}:after {
                        background-color: ${color};
                    }
                `;
                document.head.appendChild(style);
                
                // Add heart to container
                container.appendChild(heart);
                
                // Remove heart after animation ends
                setTimeout(() => {
                    heart.remove();
                    style.remove();
                }, duration * 1000);
            }
            
            // Create hearts at intervals
            setInterval(createHearts, 500);
            
            // Create initial hearts
            for (let i = 0; i < 20; i++) {
                setTimeout(createHearts, i * 300);
            }
        });
    </script>
</body>
</html>
