<?php
session_start();

// Vérifier que l'utilisateur est connecté et est secrétaire
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'secretaire') {
    header("Location: ../Pages/login.php?error=Accès+interdit");
    exit;
}

// Connexion à la BDD
require '../config/database.php';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password_db);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Récupérer quelques statistiques utiles pour le secrétaire
    $nbMembers = $pdo->query("SELECT COUNT(*) FROM members WHERE is_active = 1")->fetchColumn();
    $nbEvents = $pdo->query("SELECT COUNT(*) FROM events WHERE is_active = 1")->fetchColumn();
    $nbFinances = $pdo->query("SELECT COUNT(*) FROM finances")->fetchColumn();

} catch (Exception $e) {
    die("Erreur connexion BDD: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Tableau de bord - Secrétaire</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Secrétaire - Église</a>
    <div class="d-flex">
      <a href="logout.php" class="btn btn-outline-light btn-sm">Déconnexion</a>
    </div>
  </div>
</nav>

<div class="container my-5">
  <h1 class="mb-4">Tableau de bord Secrétaire</h1>

  <div class="row">
    <div class="col-md-4">
      <div class="card text-bg-primary mb-3">
        <div class="card-body">
          <h5 class="card-title">Membres actifs</h5>
          <p class="card-text fs-4"><?= $nbMembers ?></p>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card text-bg-success mb-3">
        <div class="card-body">
          <h5 class="card-title">Événements actifs</h5>
          <p class="card-text fs-4"><?= $nbEvents ?></p>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card text-bg-warning mb-3">
        <div class="card-body">
          <h5 class="card-title">Transactions</h5>
          <p class="card-text fs-4"><?= $nbFinances ?></p>
        </div>
      </div>
    </div>
  </div>

  <h3 class="mt-5">Actions rapides</h3>
  <div class="list-group">
    <a href="manage_members.php" class="list-group-item list-group-item-action">Gérer les membres</a>
    <a href="manage_events.php" class="list-group-item list-group-item-action">Gérer les événements</a>
    <a href="manage_finances.php" class="list-group-item list-group-item-action">Gérer les finances</a>
    <a href="manage_announcements.php" class="list-group-item list-group-item-action">Gérer les annonces</a>
  </div>
</div>

</body>
</html>
