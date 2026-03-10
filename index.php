<?php
session_start();
include 'TRAITEMENTS/fonctions.php'; // Ton fichier de connexion PDO (à adapter)

if (isset($_POST['seconnecter'])) {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    try {
        $sql = "SELECT * FROM organisateur WHERE username = :username AND mtpass = :password";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':username', $username, PDO::PARAM_STR);
        $stmt->bindParam(':password', $password, PDO::PARAM_STR);
        $stmt->execute();

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['phone'] = $user['telephone']; // optionnel
            $_SESSION['prenom'] = $user['prenom'];   // optionnel
            $_SESSION['role'] = $user['role'];

            if ($user['role'] === 'admin') {
                echo "<script>window.location.href = 'loader.html?redirect=atech_libala.php';</script>";
                exit();
            } else if ($user['role'] === 'organisateur') {
                echo "<script>window.location.href = 'loader.html?redirect=evenement.php';</script>";
                exit();
            } else {
                header("Location: index.php");
                exit();
            }
        } else {
            $_SESSION['login_error'] = "Nom d'utilisateur ou mot de passe incorrect.";
            header("Location: index.php");
            exit();
        }

    } catch (PDOException $e) {
        die("Erreur de connexion : " . $e->getMessage());
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ATECH_LIBALA - Connexion</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(to right,rgba(159, 134, 5, 0.09),rgba(113, 16, 16, 0.13));
        }

        .login-container {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            box-shadow : 5px 5px 15px rgba(154, 108, 9, 0.75);
        }

        .login-card {
            background: white;
            padding: 2rem;
            border-radius: 25px;
            box-shadow: 5px 5px 15px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 400px;
            position: relative;
        }

        .login-card::after {
            content: '';
            position: absolute;
            top: 5px;
            left: 5px;
            right: -5px;
            bottom: -5px;
            border-radius: 25px;
            background: linear-gradient(to bottom right, #e91e63,rgb(180, 155, 15));
            z-index: -1;
        }

        .login-title {
            color:rgb(61, 54, 3);
            text-align: center;
            font-size: 1.5rem;
            font-weight: bold;
            margin-bottom: 2rem;
        }

        .form-control {
            border: 2px solid rgb(216, 14, 82);
            border-radius: 50px;
            padding: 0.75rem 1.5rem;
            margin-bottom: 1rem;
        }

        .form-control:focus {
            box-shadow: none;
            border-color:rgb(180, 155, 15);
        }

        .forgot-password {
            color: #666;
            text-decoration: none;
            font-size: 0.9rem;
            margin-bottom: 1rem;
            display: block;
        }

        .forgot-password:hover {
            color:rgb(229, 65, 15);
            text-decoration: underline;
        }

        .btn-connect {
            background: linear-gradient(to right, #e91e63,rgb(180, 155, 15));
            border: none;
            border-radius: 50px;
            color: white;
            padding: 0.75rem 2rem;
            width: 100%;
            font-weight: bold;
            text-transform: uppercase;
            transition: opacity 0.3s;
        }

        .btn-connect:hover {
            opacity: 0.9;
        }

        .atech-logo {
            max-width: 150px;
            height: auto;
            margin-bottom: 1rem;
        }

        .error-message {
            color: red;
            text-align: center;
            margin-bottom: 0.8rem;
            font-style: italic;
            animation: fadeInSlide 0.8s ease-in-out;
        }

        @keyframes fadeInSlide {
            0% {
                opacity: 0;
                transform: translateY(-20px);
            }
            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 768px) {
            body {
                background: #f5f5f5;
            }

            .login-container {
                padding: 1rem;
            }

            .login-card {
                padding: 1.5rem;
            }

            .atech-logo {
                max-width: 120px;
            }
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="login-container">
            <div class="login-card">
                <div class="brand-section text-center">
                    <img src="images/logo.png" alt="ATECH Logo" class="atech-logo img-fluid">
                </div>

                <h2 class="login-title">CONNECTION</h2>

                <?php if (isset($_SESSION['login_error'])): ?>
                    <div class="error-message">
                        <?php 
                            echo $_SESSION['login_error']; 
                            unset($_SESSION['login_error']); 
                        ?>
                    </div>
                <?php endif; ?>

                <form action="index.php" method="post">
                    <div class="mb-3">
                        <input type="text" class="form-control" placeholder="Username" name="username" required>
                    </div>
                    <div class="mb-3">
                        <input type="text" name="password" class="form-control" placeholder="Mot de passe" required>
                    </div>
                    <a href="#" class="forgot-password"></a>
                    <button type="submit" name="seconnecter"class="btn btn-connect">SE CONNECTER</button>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
</body>
</html>
