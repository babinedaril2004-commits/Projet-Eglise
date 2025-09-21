<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Connexion - Église Saint Étienne</title>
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
    .login-container {
      background: #fff;
      border-radius: 16px;
      box-shadow: 0 2px 16px rgba(44,62,80,0.13);
      padding: 2.5rem 2rem;
      max-width: 400px;
      width: 100%;
      margin-top: 5vh;
    }
    .login-title {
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
    .btn-login {
      background: #ffd700;
      color: #232526;
      font-weight: 600;
      border-radius: 24px;
      border: none;
      width: 100%;
      padding: 0.7rem;
      font-size: 1.05rem;
      margin-top: .6rem;
      transition: background 0.2s, color 0.2s, transform 0.1s;
      box-shadow: 0 2px 8px rgba(44,62,80,0.10);
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .btn-login:active {
      transform: scale(0.97);
    }
    .btn-login:hover, .btn-login:focus {
      background: #b8860b;
      color: #fff;
    }
    .login-logo {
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
    .password-toggle {
      position: absolute;
      right: 15px;
      top: 50%;
      transform: translateY(-50%);
      cursor: pointer;
      color: #777;
    }
  </style>
</head>
<body>
  <div class="login-container">
    <img class="login-logo" src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQnHOlZS6sh6nXHdCrswAnORdrvYV5llbL-5g&s" alt="Logo Église">
    <div class="login-title">
      <i class="bi bi-person-circle me-1"></i>
      Connexion
    </div>
    <div id="alert-container"></div>
    
    <form id="loginForm" method="POST" action="../Traitements/Traitement_login.php">
      <div class="mb-3">
        <label for="email" class="form-label">Adresse email</label>
        <input type="email" class="form-control" id="email" name="email" required placeholder="Votre email">
      </div>
      <div class="mb-3 position-relative">
        <label for="password" class="form-label">Mot de passe</label>
        <input type="password" class="form-control" id="password" name="password" required placeholder="Votre mot de passe">
        <i class="bi bi-eye password-toggle" id="togglePassword"></i>
      </div>
      <button type="submit" class="btn btn-login">
        <i class="bi bi-box-arrow-in-right me-2"></i>Se connecter
      </button>
    </form>
    <div class="form-text">
      <a href="inscription.php">Pas de compte ?</a>
    </div>
    <div class="form-text">
      <a href="../index.php">Home</a>
    </div>
  </div>

  <script>
    // Sélecteurs
    const form = document.getElementById('loginForm');
    const email = document.getElementById('email');
    const password = document.getElementById('password');
    const togglePassword = document.getElementById('togglePassword');
    const alertContainer = document.getElementById('alert-container');

    // Toggle mot de passe visible/invisible
    togglePassword.addEventListener('click', () => {
      const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
      password.setAttribute('type', type);
      togglePassword.classList.toggle('bi-eye');
      togglePassword.classList.toggle('bi-eye-slash');
    });

    // Validation du formulaire côté client
    form.addEventListener('submit', function(e) {
      let messages = [];

      if (email.value.trim() === '' || !email.value.includes('@')) {
        messages.push("Veuillez entrer une adresse email valide.");
      }
      if (password.value.trim() === '') {
        messages.push("Le mot de passe est requis.");
      }

      if (messages.length > 0) {
        e.preventDefault();
        showAlert(messages.join('<br>'), 'danger');
      }
    });

    // Fonction affichage d'alerte
    function showAlert(message, type) {
      alertContainer.innerHTML = `
        <div class="alert alert-${type} alert-dismissible fade show" role="alert">
          ${message}
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>`;
    }
  </script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
