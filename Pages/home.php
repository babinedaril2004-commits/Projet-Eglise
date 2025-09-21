<?php
session_start();

// Vérifier si l'utilisateur est connecté et a le rôle "fidele"
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'fidele') {
    header("Location: login.php?error=Accès non autorisé");
    exit;
}

// Récupération des infos de session
$prenom = isset($_SESSION['first_name']) ? $_SESSION['first_name'] : '';
$nom    = isset($_SESSION['last_name']) ? $_SESSION['last_name'] : '';
$email  = isset($_SESSION['user_email']) ? $_SESSION['user_email'] : '';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Accueil Fidèle</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <!-- Barre de navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Église Catholique</a>
            
            <div class="collapse navbar-collapse justify-content-end">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <span class="navbar-text text-white me-3">
                            👤 <?= htmlspecialchars($prenom . " " . $nom) ?>
                        </span>
                    </li>
                    <li class="nav-item">
                        <a href="logout.php" class="btn btn-outline-light">Déconnexion</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="alert alert-success">
            Bienvenue cher(e) fidèle <strong><?= htmlspecialchars($prenom . " " . $nom) ?></strong> !
        </div>

        <!-- Profil -->
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                Mon Profil
            </div>
            <div class="card-body">
                <p><strong>Nom :</strong> <?= htmlspecialchars($nom) ?></p>
                <p><strong>Prénom :</strong> <?= htmlspecialchars($prenom) ?></p>
                <p><strong>Email :</strong> <?= htmlspecialchars($email) ?></p>
                <p><strong>Rôle :</strong> Fidèle</p>
            </div>
        </div>
    </div>

</body>
</html>
