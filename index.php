<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Projet Eglise</title>
  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <!-- Bootstrap Icons for login button -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  <style>
    body { background: #f8f9fa; }
    .hero {
      background: linear-gradient(135deg,#1a1a1a,#2c2c2c);
      color: white;
      padding: 6rem 2rem;
      text-align: center;
      position: relative;
      overflow: hidden;
    }
    .hero::before {
      content: "";
      position: absolute;
      top: 0; left: 0; right: 0; bottom: 0;
      background: url("https://media-files.abidjan.net/photo/DSC_0111(9).JPG") center/cover no-repeat;
      opacity: 0.35;
      z-index: 1;
    }
    .hero::after {
      content: "";
      position: absolute;
      top: 0; left: 0; right: 0; bottom: 0;
      background: rgba(0,0,0,0.45);
      z-index: 2;
    }
    .hero > * {
      position: relative;
      z-index: 3;
    }
    .hero h1 {
      animation: slideDown 1s ease forwards;
      font-size: 2.6rem;
      margin-bottom: 1rem;
      text-shadow: 0 3px 12px rgba(0,0,0,0.3);
    }
    .hero p {
      animation: slideUp 1s ease forwards;
      font-size: 1.25rem;
      margin-bottom: 2rem;
      text-shadow: 0 2px 8px rgba(0,0,0,0.2);
    }
    @keyframes slideDown {
      0%{opacity:0; transform:translateY(-50px);}
      100%{opacity:1; transform:translateY(0);}
    }
    @keyframes slideUp {
      0%{opacity:0; transform:translateY(50px);}
      100%{opacity:1; transform:translateY(0);}
    }
    .btn.btn-warning.btn-lg, button.btn-warning.btn-lg {
      background: #ffd700;
      color: #1a1a1a;
      border: none;
      padding: 12px 32px;
      border-radius: 7px;
      font-weight: bold;
      font-size: 1.15rem;
      box-shadow: 0 2px 8px rgba(44,62,80,0.10);
      transition: background 0.3s, color 0.3s;
    }
    .btn.btn-warning.btn-lg:hover, button.btn-warning.btn-lg:hover {
      background: #b8860b;
      color: #fff;
    }
    /* Stat Cards */
    .stat-card {
      background: #fff;
      border-radius: 14px;
      box-shadow: 0 2px 12px rgba(44,62,80,0.10);
      padding: 2rem 1rem;
      text-align: center;
      transition: transform .2s, box-shadow .2s;
      border: none;
      opacity:0;
      transform: translateY(20px);
      transition: all 0.5s;
    }
    .stat-card.show {
      opacity:1;
      transform: translateY(0);
    }
    .stat-card h3 {
      font-size: 2.1rem;
      color: #ffd700;
      margin-bottom: 0.5rem;
      font-weight: 700;
    }
    .stat-card p {
      color: #2c2c2c;
      font-size: 1.05rem;
      margin-bottom: 0;
      font-weight: 500;
    }
    /* Section titles */
    h2 {
      font-weight: 700;
      font-size: 2rem;
      color: #2c2c2c;
      margin-bottom: 2rem;
    }
    /* Cards */
    .card {
      border-radius: 14px;
      box-shadow: 0 2px 12px rgba(44,62,80,0.08);
      border: none;
      background: #fff;
      opacity:0;
      transform: translateY(20px);
      transition: all 0.5s;
    }
    .card.show {
      opacity:1;
      transform: translateY(0);
    }
    .card-img-top {
      border-radius: 10px 10px 0 0;
      height: 180px;
      object-fit: cover;
      background: #eee;
    }
    .event-card h4, .announcement-card h4 {
      color: #1a1a1a;
      font-weight: 600;
      font-size: 1.2rem;
      margin-bottom: .6rem;
    }
    .event-card p, .announcement-card p {
      font-size: 1rem;
      color: #232526;
    }
    /* Login button custom style */
    .btn-login {
      background: #ffd700;
      color: #1a1a1a;
      font-weight: 600;
      border-radius: 24px;
      padding: 0.5rem 1.5rem;
      transition: background 0.2s, color 0.2s, box-shadow 0.2s;
      box-shadow: 0 2px 8px rgba(44,62,80,0.10);
      display: inline-flex;
      align-items: center;
      font-size: 1rem;
    }
    .btn-login:hover, .btn-login:focus {
      background: #b8860b;
      color: #fff;
      box-shadow: 0 4px 16px rgba(44,62,80,0.20);
    }
    /* Responsive: place login below on mobile */
    @media (max-width: 991px) {
      .btn-login {
        margin-top: 0.7rem;
        width: 100%;
        justify-content: center;
      }
      .hero { padding: 3.5rem 0.5rem;}
      .card-img-top { height: 120px;}
    }
    /* Footer */
    footer {
      background: #343a40;
      color: #fff;
      padding: 2rem;
      text-align: center;
      margin-top: 2rem;
      border-radius: 16px 16px 0 0;
      font-size: 1rem;
    }
  </style>
</head>
<body>

  <!-- HEADER -->
  <header class="sticky-top bg-dark">
    <nav class="navbar navbar-expand-lg navbar-dark container">
      <a class="navbar-brand d-flex align-items-center" href="#">
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQnHOlZS6sh6nXHdCrswAnORdrvYV5llbL-5g&s" alt="Logo" height="40" class="me-2 rounded">
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto align-items-lg-center">
          <li class="nav-item"><a class="nav-link" href="#accueil">Accueil</a></li>
          <li class="nav-item"><a class="nav-link" href="#apropos">À propos</a></li>
          <li class="nav-item"><a class="nav-link" href="#evenements">Événements</a></li>
          <li class="nav-item"><a class="nav-link" href="#annonces">Annonces</a></li>
          <li class="nav-item"><a class="nav-link" href="#dons">Dons</a></li>
          <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
          <!-- BOUTON LOGIN -->
          <li class="nav-item ms-lg-3">
            <a class="btn btn-login" href="Pages/login.php">
              <i class="bi bi-person-circle me-2"></i>Login
            </a>
          </li>
        </ul>
      </div>
    </nav>
  </header>

  <!-- HERO -->
  <section id="accueil" class="hero d-flex flex-column justify-content-center align-items-center text-center">
    <h1>Bienvenue à l'Église Saint Étienne</h1>
    <p>Eglise aux mille merveilles</p>
    <a href="#dons" class="btn btn-warning btn-lg">Faire un don</a>
  </section>

  <!-- STATISTIQUES -->
  <section class="py-5 text-center bg-light">
    <div class="container">
      <h2>Notre Communauté</h2>
      <div class="row mt-4 g-4">
        <div class="col-md-3">
          <div class="card stat-card p-3">
            <h3 class="text-warning"><?php echo $stats['total']; ?></h3>
            <p>Membres</p>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card stat-card p-3">
            <h3 class="text-warning"><?php echo $stats['active']; ?></h3>
            <p>Membres Actifs</p>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card stat-card p-3">
            <h3 class="text-warning"><?php echo count($events); ?></h3>
            <p>Événements à venir</p>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card stat-card p-3">
            <h3 class="text-warning"><?php echo count($announcements); ?></h3>
            <p>Annonces récentes</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- A PROPOS -->
  <section id="apropos" class="py-5">
    <div class="container text-center">
      <h2>À propos</h2>
      <p class="text-muted mb-5">L'Église Saint Étienne est une communauté de foi ouverte à tous...</p>
      <div class="row g-4">
        <div class="col-md-6">
          <div class="card stat-card p-3 card-body">
            <img src="https://media-files.abidjan.net/photo/jubile_dor_st_etienne_koumassi-0012.jpg" class="card-img-top mb-3" alt="">
            <h3>Notre temple</h3>
            <p>Un lieu de paix et de spiritualité...</p>
          </div>
        </div>
        <div class="col-md-6">
          <div class="card stat-card p-3 card-body">
            <img src="https://media-files.abidjan.net/photo/DSC_0111(9).JPG" class="card-img-top mb-3" alt="">
            <h3>Notre communauté</h3>
            <p>Des fidèles unis par la foi...</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- EVENEMENTS -->
  <section id="evenements" class="py-5 bg-light">
    <div class="container">
      <h2 class="text-center mb-4">Événements à venir</h2>
      <div class="row g-4">
        <?php if(empty($events)): ?>
          <div class="col-12">
            <div class="alert alert-warning text-center">Aucun événement prévu</div>
          </div>
        <?php else: ?>
          <?php foreach($events as $event): ?>
          <div class="col-md-4">
            <div class="card event-card p-3">
              <h4><?php echo htmlspecialchars($event['title']); ?></h4>
              <p><strong>Date :</strong> <?php echo formatDate($event['event_date'],'d/m/Y H:i'); ?></p>
              <p><strong>Lieu :</strong> <?php echo htmlspecialchars($event['location']); ?></p>
            </div>
          </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>
  </section>

  <!-- ANNONCES -->
  <section id="annonces" class="py-5">
    <div class="container">
      <h2 class="text-center mb-4">Annonces paroissiales</h2>
      <div class="row g-4">
        <?php if(empty($announcements)): ?>
          <div class="col-12">
            <div class="alert alert-warning text-center">Aucune annonce</div>
          </div>
        <?php else: ?>
          <?php foreach($announcements as $announcement): ?>
          <div class="col-md-4">
            <div class="card announcement-card p-3">
              <h4><?php echo htmlspecialchars($announcement['title']); ?></h4>
              <p><strong>Date :</strong> <?php echo formatDate($announcement['created_at'],'d/m/Y'); ?></p>
              <p><?php echo htmlspecialchars($announcement['content']); ?></p>
            </div>
          </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>
  </section>

  <!-- DONS -->
  <section id="dons" class="py-5 text-center">
    <button class="btn btn-warning btn-lg" data-bs-toggle="modal" data-bs-target="#donModal">Faire un don en ligne</button>
  </section>

  <!-- MODAL DE DON -->
  <div class="modal fade" id="donModal" tabindex="-1">
    <div class="modal-dialog">
      <div class="modal-content">
        <form method="POST" action="api/donation.php">
          <div class="modal-header">
            <h5 class="modal-title">Faire un don</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
            <div class="mb-3"><label>Nom (optionnel)</label><input type="text" class="form-control" name="donor_name"></div>
            <div class="mb-3"><label>Montant (FCFA)</label><input type="number" class="form-control" name="amount" required min="100"></div>
            <div class="mb-3"><label>Type de don</label>
              <select class="form-select" name="donation_type" required>
                <option value="don">Don libre</option>
                <option value="cotisation">Cotisation</option>
                <option value="collecte">Collecte spéciale</option>
              </select>
            </div>
            <div class="mb-3"><label>Message (optionnel)</label><textarea class="form-control" name="message"></textarea></div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
            <button type="submit" class="btn btn-warning">Confirmer le don</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- CONTACT -->
  <section id="contact" class="py-5">
    <div class="container">
      <h2 class="text-center mb-4">Contact</h2>
      <div class="row">
        <div class="col-md-6">
          <form method="POST" action="api/contact.php">
            <div class="mb-3"><input type="text" class="form-control" name="name" placeholder="Votre nom" required></div>
            <div class="mb-3"><input type="email" class="form-control" name="email" placeholder="Votre email" required></div>
            <div class="mb-3"><textarea class="form-control" name="message" placeholder="Votre message" required></textarea></div>
            <button type="submit" class="btn btn-primary">Envoyer le message</button>
          </form>
        </div>
        <div class="col-md-6">
          <p>📍 <strong>Adresse :</strong> Abidjan, Côte d'Ivoire</p>
          <p>☎ <strong>Téléphone :</strong> +225 01 23 45 67</p>
          <p>✉️ <strong>Email :</strong> contact@eglise-saint-etienne.ci</p>
        </div>
      </div>
    </div>
  </section>

  <!-- FOOTER -->
  <footer>
    &copy; <?php echo date('Y'); ?> — Tous droits réservés
  </footer>

  <!-- Animation au scroll -->
  <script>
    function revealOnScroll() {
      const items = document.querySelectorAll('.stat-card, .card, .event-card, .announcement-card');
      const triggerBottom = window.innerHeight * 0.85;
      items.forEach(item => {
        const itemTop = item.getBoundingClientRect().top;
        if(itemTop < triggerBottom){ item.classList.add('show'); }
      });
    }
    window.addEventListener('scroll', revealOnScroll);
    window.addEventListener('load', revealOnScroll);
  </script>

</body>
</html>