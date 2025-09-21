<?php
session_start();

require '../config/database.php';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
    die("Erreur connexion BDD: " . $e->getMessage());
}

// Récupération des données
$first_name       = isset($_POST['first_name']) ? trim($_POST['first_name']) : '';
$last_name        = isset($_POST['last_name']) ? trim($_POST['last_name']) : '';
$email            = isset($_POST['email']) ? trim($_POST['email']) : '';
$phone            = isset($_POST['phone']) ? trim($_POST['phone']) : '';
$password         = isset($_POST['password']) ? $_POST['password'] : '';
$confirm_password = isset($_POST['confirm_password']) ? $_POST['confirm_password'] : '';
$role             = isset($_POST['role']) ? strtolower(trim($_POST['role'])) : '';

// Vérification des champs obligatoires
if (empty($first_name) || empty($last_name) || empty($email) || empty($password)) {
    header("Location: ../Pages/inscription.php?error=Veuillez remplir tous les champs obligatoires");
    exit;
}

// Vérification email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header("Location: ../Pages/inscription.php?error=Adresse email invalide");
    exit;
}

// Vérification longueur mot de passe
if (strlen($password) < 8) {
    header("Location: ../Pages/inscription.php?error=Mot de passe trop court (minimum 8 caractères)");
    exit;
}

// Vérification des mots de passe
if ($password !== $confirm_password) {
    header("Location: ../Pages/inscription.php?error=Les mots de passe ne correspondent pas");
    exit;
}

// Vérification du rôle
$valid_roles = ['fidele', 'pretre', 'catechiste', 'choriste', 'cevb', 'benevole'];
if (!in_array($role, $valid_roles)) {
    $role = 'fidele';
}

// Vérification si l'email existe déjà
$check = $pdo->prepare("SELECT id FROM users WHERE email = ?");
$check->execute([$email]);
if ($check->fetch()) {
    header("Location: ../Pages/inscription.php?error=Cette adresse email est déjà utilisée");
    exit;
}

// Hash du mot de passe
$hashed_password = password_hash($password, PASSWORD_BCRYPT);

try {
    $pdo->beginTransaction();

    // Insertion dans users
    $stmtUser = $pdo->prepare("INSERT INTO users (email, password, role) VALUES (?, ?, ?)");
    $stmtUser->execute([$email, $hashed_password, $role]);
    $user_id = $pdo->lastInsertId();

    $stmtMember = $pdo->prepare("INSERT INTO members (user_id, first_name, last_name, email, phone, member_type) 
                             VALUES (?, ?, ?, ?, ?, ?)");
    $stmtMember->execute([$user_id, $first_name, $last_name, $email, $phone, $role]);

    $pdo->commit();

    header("Location: ../Pages/inscription.php?success=Inscription réussie !");
    exit;

} catch (Exception $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    header("Location: ../Pages/inscription.php?error=Erreur lors de l'inscription");
    exit;
}
?>