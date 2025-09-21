<?php
session_start();

// Vérifier que l'utilisateur est connecté et est admin
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../Pages/login.php?error=Accès+interdit");
    exit;
}

// Connexion à la BDD
require '../config/database.php'; // ce fichier doit définir $host, $dbname, $username, $password_db

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Récupérer quelques statistiques
    $nbUsers = (int) $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
    $nbMembers = (int) $pdo->query("SELECT COUNT(*) FROM members")->fetchColumn();
    $nbEvents = (int) $pdo->query("SELECT COUNT(*) FROM events")->fetchColumn();
    $nbFinances = (int) $pdo->query("SELECT COUNT(*) FROM finances")->fetchColumn();

} catch (Exception $e) {
    die("Erreur connexion BDD: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Tableau de bord - Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Admin - Église</a>
    <div class="d-flex">
      <a href="logout.php" class="btn btn-outline-light btn-sm">Déconnexion</a>
    </div>
  </div>
</nav>

<div class="container my-5">
  <h1 class="mb-4">Tableau de bord Administrateur</h1>

  <div class="row">
    <div class="col-md-3">
      <div class="card text-bg-primary mb-3">
        <div class="card-body">
          <h5 class="card-title">Utilisateurs</h5>
          <p class="card-text fs-4"><?= htmlspecialchars($nbUsers, ENT_QUOTES, 'UTF-8') ?></p>
        </div>
      </div>
    </div>

    <div class="col-md-3">
      <div class="card text-bg-success mb-3">
        <div class="card-body">
          <h5 class="card-title">Membres</h5>
          <p class="card-text fs-4"><?= htmlspecialchars($nbMembers, ENT_QUOTES, 'UTF-8') ?></p>
        </div>
      </div>
    </div>

    <div class="col-md-3">
      <div class="card text-bg-warning mb-3">
        <div class="card-body">
          <h5 class="card-title">Événements</h5>
          <p class="card-text fs-4"><?= htmlspecialchars($nbEvents, ENT_QUOTES, 'UTF-8') ?></p>
        </div>
      </div>
    </div>

    <div class="col-md-3">
      <div class="card text-bg-danger mb-3">
        <div class="card-body">
          <h5 class="card-title">Transactions</h5>
          <p class="card-text fs-4"><?= htmlspecialchars($nbFinances, ENT_QUOTES, 'UTF-8') ?></p>
        </div>
      </div>
    </div>
  </div>

  <h3 class="mt-5">Actions rapides</h3>
  <div class="list-group">
    <a href="manage_users.php" class="list-group-item list-group-item-action">Gérer les utilisateurs</a>
    <a href="manage_members.php" class="list-group-item list-group-item-action">Gérer les membres</a>
    <a href="manage_events.php" class="list-group-item list-group-item-action">Gérer les événements</a>
    <a href="manage_finances.php" class="list-group-item list-group-item-action">Gérer les finances</a>
    <a href="manage_announcements.php" class="list-group-item list-group-item-action">Gérer les annonces</a>
  </div>
</div>

</body>
</html>
