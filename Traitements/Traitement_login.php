<?php
// Traitement_login.php
session_start();

// Inclure la config BDD (doit définir $host, $dbname, $username, $password_db)
require '../config/database.php';

header('Content-Type: application/json');

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
    echo json_encode(array(
        "success" => false,
        "message" => "Erreur connexion BDD: " . $e->getMessage()
    ));
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';

    if ($email === '' || $password === '') {
        echo json_encode(array(
            "success" => false,
            "message" => "Veuillez remplir tous les champs."
        ));
        exit;
    }

    // Récupérer l'utilisateur actif
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND is_active = 1 LIMIT 1");
    $stmt->execute(array($email));
    $userData = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$userData || !password_verify($password, $userData['password'])) {
        echo json_encode(array(
            "success" => false,
            "message" => "Email ou mot de passe incorrect."
        ));
        exit;
    }

    // Enregistrer la session
    $_SESSION['user_id']    = $userData['id'];
    $_SESSION['user_email'] = $userData['email'];
    $_SESSION['user_role']  = $userData['role'];

    // Enregistrer session en base (compatible PHP < 7)
    $session_id = session_id();
    $ip_address = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '';
    $user_agent = isset($_SERVER['HTTP_USER_AGENT']) ? $_SERVER['HTTP_USER_AGENT'] : '';
    $expires_at = date('Y-m-d H:i:s', time() + 3600); // 1h

    $stmt = $pdo->prepare(
        "REPLACE INTO user_sessions (id, user_id, ip_address, user_agent, expires_at) 
         VALUES (?, ?, ?, ?, ?)"
    );
    $stmt->execute(array($session_id, $userData['id'], $ip_address, $user_agent, $expires_at));

    // Choisir la redirection selon le rôle
    $redirect = "../Pages/home.php";
    if ($userData['role'] === 'admin') {
        $redirect = "../Pages/admin_dashboard.php";
    } elseif ($userData['role'] === 'pretre') {
        $redirect = "../Pages/pretre_dashboard.php";
    } elseif ($userData['role'] === 'secretaire') {
        $redirect = "../Pages/secretaire_dashboard.php";
    }

    echo json_encode(array(
        "success"  => true,
        "message"  => "Connexion réussie, redirection en cours...",
        "redirect" => $redirect
    ));
    exit;

} else {
    echo json_encode(array(
        "success" => false,
        "message" => "Méthode invalide."
    ));
    exit;
}
