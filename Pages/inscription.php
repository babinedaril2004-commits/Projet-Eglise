<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Inscription - Église Saint Étienne</title>
  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  <style>
    body {
      background: #f8f9fa;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
    }
    .register-container {
      background: #fff;
      border-radius: 16px;
      box-shadow: 0 2px 16px rgba(44,62,80,0.13);
      padding: 2.5rem 2rem;
      max-width: 450px;
      width: 100%;
      margin-top: 5vh;
    }
    .register-title {
      color: #2c2c2c;
      font-weight: 700;
      margin-bottom: 1.2rem;
      text-align: center;
    }
    .form-control {
      border-radius: 10px;
      font-size: 1rem;
      padding: .7rem;
    }
    .btn-register {
      background: #ffd700;
      color: #232526;
      font-weight: 600;
      border-radius: 24px;
      border: none;
      width: 100%;
      padding: 0.7rem;
      font-size: 1.05rem;
      margin-top: .6rem;
      transition: background 0.2s, color 0.2s;
      box-shadow: 0 2px 8px rgba(44,62,80,0.10);
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .btn-register:hover, .btn-register:focus {
      background: #b8860b;
      color: #fff;
    }
    .register-logo {
      display: block;
      margin: 0 auto 1.2rem auto;
      border-radius: 12px;
      width: 60px;
      height: 60px;
      object-fit: cover;
      box-shadow: 0 2px 8px rgba(44,62,80,0.12);
    }
    .form-text {
      text-align: center;
      margin-top: 1rem;
      color: #666;
    }
    .alert {
      margin-bottom: 1.2rem;
    }
    #password-strength {
      font-size: 0.85rem;
      margin-top: 5px;
    }
  </style>
</head>
<body>
  <div class="register-container">
    <img class="register-logo" src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQnHOlZS6sh6nXHdCrswAnORdrvYV5llbL-5g&s" alt="Logo Église">
    <div class="register-title">
      <i class="bi bi-person-plus-fill me-1"></i>
      Inscription
    </div>
    <?php
      if (isset($_GET['error'])) {
          echo '<div class="alert alert-danger">'.htmlspecialchars($_GET['error']).'</div>';
      }
      if (isset($_GET['success'])) {
          echo '<div class="alert alert-success">'.htmlspecialchars($_GET['success']).'</div>';
      }
    ?>
    <form id="registerForm" method="POST" action="../Traitements/Traitement_inscription.php">
      <div class="mb-3">
        <label for="last_name" class="form-label">Nom</label>
        <input type="text" class="form-control" id="last_name" name="last_name" required placeholder="Votre nom">
      </div>
      <div class="mb-3">
        <label for="first_name" class="form-label">Prénom</label>
        <input type="text" class="form-control" id="first_name" name="first_name" required placeholder="Votre prénom">
      </div>
      <div class="mb-3">
        <label for="email" class="form-label">Adresse email</label>
        <input type="email" class="form-control" id="email" name="email" required placeholder="Votre email">
      </div>
      <div class="mb-3">
        <label for="phone" class="form-label">Téléphone (optionnel)</label>
        <input type="text" class="form-control" id="phone" name="phone" placeholder="Votre téléphone">
      </div>
      <div class="mb-3">
        <label for="password" class="form-label">Mot de passe</label>
        <input type="password" class="form-control" id="password" name="password" required placeholder="Votre mot de passe">
        <div id="password-strength" class="text-muted"></div>
      </div>
      <div class="mb-3">
        <label for="confirm_password" class="form-label">Confirmer le mot de passe</label>
        <input type="password" class="form-control" id="confirm_password" name="confirm_password" required placeholder="Confirmez votre mot de passe">
        <div id="password-match" class="text-danger d-none">⚠️ Les mots de passe ne correspondent pas</div>
      </div>
      <div class="mb-3">
        <label for="role" class="form-label">Rôle</label>
        <select class="form-select" id="role" name="role" required>
          <option value="fidele" >Fidèle</option>
          <option value="secretaire">Secrétaire</option>
          <option value="pretre">Prêtre</option>
          <option value="admin">Administrateur</option>
        </select>
      </div>

      <button type="submit" class="btn btn-register">
        <i class="bi bi-person-check-fill me-2"></i>S'inscrire
      </button>
    </form>
    <div class="form-text">
      <a href="login.php">Déjà un compte ? Connectez-vous</a>
    </div>
  </div>

  <script>
    const form = document.getElementById('registerForm');
    const password = document.getElementById('password');
    const confirmPassword = document.getElementById('confirm_password');
    const passwordStrength = document.getElementById('password-strength');
    const passwordMatch = document.getElementById('password-match');

    // Vérification de la force du mot de passe
    password.addEventListener('input', () => {
      const value = password.value;
      let strength = "Faible ❌";
      let color = "red";

      if (value.length >= 8 && /[A-Z]/.test(value) && /\d/.test(value) && /[^A-Za-z0-9]/.test(value)) {
        strength = "Très fort ✅";
        color = "green";
      } else if (value.length >= 6 && /[A-Z]/.test(value) && /\d/.test(value)) {
        strength = "Moyen ⚠️";
        color = "orange";
      }

      passwordStrength.textContent = "Force du mot de passe : " + strength;
      passwordStrength.style.color = color;
    });

    // Vérification que les mots de passe correspondent
    confirmPassword.addEventListener('input', () => {
      if (confirmPassword.value !== password.value) {
        passwordMatch.classList.remove('d-none');
      } else {
        passwordMatch.classList.add('d-none');
      }
    });

    // Bloquer envoi si mdp ne correspondent pas
    form.addEventListener('submit', (e) => {
      if (password.value !== confirmPassword.value) {
        e.preventDefault();
        alert("⚠️ Les mots de passe ne correspondent pas !");
      }
    });
  </script>
</body>
</html>
