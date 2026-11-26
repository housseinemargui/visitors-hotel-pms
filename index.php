<?php
require 'config.php';

$message_booking = "";


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reserver_btn'])) {
    $nom = trim($_POST['nom_client'] ?? '');
    $tel = trim($_POST['telephone'] ?? '');
    $arrivee =$_POST['date_arrivee'] ?? '';
    $depart =$_POST['date_depart'] ?? '';
    $chambre =$_POST['type_chambre'] ?? '';

    if ($nom && $tel &&$arrivee && $depart &&$chambre) {
        $stmt =$pdo->prepare("INSERT INTO reservations (nom_client, telephone, date_arrivee, date_depart, type_chambre) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$nom,$tel, $arrivee,$depart, $chambre]);$message_booking = "✅ Votre réservation a bien été enregistrée ! Notre réception vous contactera sous peu.";
    } else {
        $message_booking = "⚠️ Veuillez remplir tous les champs obligatoires.";
    }
}

$chambres =$pdo->query("SELECT * FROM chambres ORDER BY numero ASC")->fetchAll();


$images_chambres = [
    '101' => 'https://images.unsplash.com/photo-1611892440504-42a792e24d32?auto=format&fit=crop&w=800&q=80',
    '102' => 'https://images.unsplash.com/photo-1590490360182-c33d57733427?auto=format&fit=crop&w=800&q=80',
    '201' => 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=800&q=80',
    '202' => 'https://images.unsplash.com/photo-1566665797739-1674de7a421a?auto=format&fit=crop&w=800&q=80',
    '301' => 'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?auto=format&fit=crop&w=800&q=80'
];
$default_img = 'https://images.unsplash.com/photo-1578683010236-d716f9a3f461?auto=format&fit=crop&w=800&q=80';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visitors Hotel — Luxe, Confort & Hospitalité</title>
    <style>
        :root {
            --primary: #1a2634;
            --gold: #c59d5f;
            --gold-dark: #b0884a;
            --light: #f8f9fa;
            --text: #2c3e50;
            --muted: #6c757d;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; scroll-behavior: smooth; }
        body { background: var(--light); color: var(--text); line-height: 1.6; }

        
        header {
            background: rgba(26, 38, 52, 0.97);
            color: #fff;
            padding: 18px 6%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 15px rgba(0,0,0,0.2);
        }
        .logo { font-size: 1.7rem; font-weight: 800; letter-spacing: 3px; }
        .logo span { color: var(--gold); }
        nav { display: flex; align-items: center; gap: 28px; flex-wrap: wrap; }
        nav a { color: #fff; text-decoration: none; font-size: 0.95rem; font-weight: 500; transition: 0.3s; }
        nav a:hover { color: var(--gold); }
        .btn-nav { background: var(--gold); color: #fff !important; padding: 10px 20px; border-radius: 5px; font-weight: 700 !important; }
        .btn-nav:hover { background: var(--gold-dark); }

        
        .hero {
            background: linear-gradient(rgba(18, 28, 40, 0.72), rgba(18, 28, 40, 0.78)),
                        url('https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?auto=format&fit=crop&w=1600&q=85') center/cover no-repeat;
            color: #fff;
            text-align: center;
            padding: 130px 20px 150px;
        }
        .hero .subtitle { color: var(--gold); letter-spacing: 4px; font-size: 0.85rem; font-weight: 700; text-transform: uppercase; margin-bottom: 12px; }
        .hero h1 { font-size: 3.3rem; font-weight: 800; margin-bottom: 18px; line-height: 1.2; }
        .hero p { font-size: 1.15rem; max-width: 680px; margin: 0 auto; color: #e2e8f0; }

        
        .booking-wrapper { max-width: 1180px; margin: -65px auto 60px; padding: 0 20px; position: relative; z-index: 10; }
        .booking-box { background: #fff; padding: 30px; border-radius: 12px; box-shadow: 0 15px 40px rgba(0,0,0,0.12); }
        .alert { padding: 14px; border-radius: 6px; margin-bottom: 20px; font-weight: 600; background: #d4edda; color: #155724; text-align: center; }
        .booking-grid { display: grid; grid-template-columns: repeat(6, 1fr); gap: 14px; align-items: end; }
        @media (max-width: 992px) { .booking-grid { grid-template-columns: repeat(2, 1fr); } }
        @media (max-width: 576px) { .booking-grid { grid-template-columns: 1fr; } }

        .field label { display: block; font-size: 0.75rem; font-weight: 700; margin-bottom: 6px; text-transform: uppercase; color: var(--primary); letter-spacing: 0.5px; }
        .field input, .field select { width: 100%; padding: 12px; border: 1px solid #dce1e7; border-radius: 6px; font-size: 0.92rem; background: #fdfdfd; }
        .btn-submit { background: var(--gold); color: #fff; border: none; padding: 13px; border-radius: 6px; font-weight: 700; cursor: pointer; width: 100%; font-size: 0.95rem; transition: 0.3s; }
        .btn-submit:hover { background: var(--gold-dark); }

        
        .section { max-width: 1180px; margin: 80px auto; padding: 0 20px; }
        .section-header { text-align: center; margin-bottom: 45px; }
        .section-header span { color: var(--gold); font-weight: 700; text-transform: uppercase; font-size: 0.85rem; letter-spacing: 2px; }
        .section-header h2 { font-size: 2.2rem; color: var(--primary); margin-top: 6px; }

        
        .about-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 45px; align-items: center; }
        @media (max-width: 768px) { .about-grid { grid-template-columns: 1fr; } }
        .about-img img { width: 100%; border-radius: 12px; box-shadow: 0 12px 30px rgba(0,0,0,0.12); }
        .about-text h3 { font-size: 1.7rem; color: var(--primary); margin-bottom: 15px; }
        .about-text p { color: var(--muted); margin-bottom: 15px; }
        .stats { display: flex; gap: 30px; margin-top: 25px; }
        .stat-item strong { display: block; font-size: 1.8rem; color: var(--gold); }
        .stat-item span { font-size: 0.85rem; color: var(--muted); }

        
        .rooms-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(310px, 1fr)); gap: 28px; }
        .room-card { background: #fff; border-radius: 12px; overflow: hidden; box-shadow: 0 6px 20px rgba(0,0,0,0.07); transition: transform 0.3s; }
        .room-card:hover { transform: translateY(-6px); }
        .room-img { position: relative; height: 220px; overflow: hidden; }
        .room-img img { width: 100%; height: 100%; object-fit: cover; }
        .badge-status {
            position: absolute; top: 15px; right: 15px; padding: 5px 12px; border-radius: 20px;
            font-size: 0.78rem; font-weight: 700; background: #fff; color: var(--primary); box-shadow: 0 2px 8px rgba(0,0,0,0.15);
        }
        .status-dispo { color: #155724; background: #d4edda; }
        .status-occ { color: #721c24; background: #f8d7da; }
        .room-body { padding: 22px; }
        .room-body h3 { color: var(--primary); font-size: 1.2rem; margin-bottom: 8px; }
        .room-body p { font-size: 0.9rem; color: var(--muted); margin-bottom: 15px; }
        .room-footer { display: flex; justify-content: space-between; align-items: center; border-top: 1px solid #eee; padding-top: 15px; }
        .price { color: var(--gold); font-size: 1.25rem; font-weight: 800; }
        .price small { font-size: 0.8rem; color: var(--muted); font-weight: 400; }
        .btn-book-room { background: var(--primary); color: #fff; text-decoration: none; padding: 8px 16px; border-radius: 5px; font-size: 0.85rem; font-weight: 600; }

        
        .services-bg { background: #fff; padding: 70px 20px; }
        .services-grid { max-width: 1180px; margin: 0 auto; display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 25px; }
        .service-box { padding: 30px 22px; border: 1px solid #eef0f3; border-radius: 10px; text-align: center; transition: 0.3s; }
        .service-box:hover { border-color: var(--gold); box-shadow: 0 8px 25px rgba(0,0,0,0.05); }
        .service-icon { font-size: 2.3rem; margin-bottom: 14px; }
        .service-box h4 { color: var(--primary); margin-bottom: 8px; font-size: 1.1rem; }
        .service-box p { font-size: 0.88rem; color: var(--muted); }

        
        .contact-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 25px; text-align: center; }
        .contact-card { background: #fff; padding: 28px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .contact-card h4 { color: var(--primary); margin-bottom: 8px; }
        footer { background: var(--primary); color: #cbd5e1; text-align: center; padding: 30px 20px; margin-top: 60px; font-size: 0.9rem; }
        footer span { color: var(--gold); font-weight: 700; }
    </style>
</head>
<body>

<header>
    <div class="logo">VISITORS<span>.</span></div>
    <nav>
        <a href="#accueil">Accueil</a>
        <a href="#apropos">À Propos</a>
        <a href="#chambres">Chambres</a>
        <a href="#services">Services</a>
        <a href="#contact">Contact</a>
        <a href="#reserver" class="btn-nav">Réserver</a>
    </nav>
</header>

<section class="hero" id="accueil">
    <div class="subtitle">Bienvenue à l'Hôtel Visitors</div>
    <h1>Vivez une Expérience Inoubliable</h1>
    <p>Découvrez le mariage parfait entre hospitalité authentique, confort moderne et élégance au cœur de la ville.</p>
</section>

<div class="booking-wrapper" id="reserver">
    <div class="booking-box">
        <?php if ($message_booking): ?>
            <div class="alert"><?= $message_booking ?></div>
        <?php endif; ?>

        <form method="POST" action="index.php" class="booking-grid">
            <div class="field">
                <label>Nom Complet</label>
                <input type="text" name="nom_client" placeholder="Votre nom" required>
            </div>
            <div class="field">
                <label>Téléphone</label>
                <input type="text" name="telephone" placeholder="06 XX XX XX XX" required>
            </div>
            <div class="field">
                <label>Date d'arrivée</label>
                <input type="date" name="date_arrivee" required>
            </div>
            <div class="field">
                <label>Date de départ</label>
                <input type="date" name="date_depart" required>
            </div>
            <div class="field">
                <label>Type de Chambre</label>
                <select name="type_chambre" required>
                    <option value="Chambre Classique">Chambre Classique (950 MAD)</option>
                    <option value="Chambre Deluxe Balcon">Chambre Deluxe Balcon (1450 MAD)</option>
                    <option value="Suite Royale Visitors">Suite Royale Visitors (2600 MAD)</option>
                </select>
            </div>
            <div class="field">
                <button type="submit" name="reserver_btn" class="btn-submit">Réserver</button>
            </div>
        </form>
    </div>
</div>


<section class="section" id="apropos">
    <div class="about-grid">
        <div class="about-img">
            <img src="https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=900&q=80" alt="Piscine Visitors Hotel">
        </div>
        <div class="about-text">
            <span style="color:var(--gold); font-weight:700; letter-spacing:2px; font-size:0.85rem;">NOTRE HISTOIRE</span>
            <h3>L'Excellence Hôtelière & Sécurité Connectée</h3>
            <p>L'Hôtel Visitors vous accueille dans un cadre raffiné alliant architecture contemporaine, service personnalisé 24h/24 et infrastructures intelligentes de dernière génération.</p>
            <p>Chaque chambre est équipée d'un système de téléphonie IPBX relié directement au Room Service et d'une protection incendie certifiée pour votre tranquillité d'esprit.</p>
            <div class="stats">
                <div class="stat-item"><strong>45+</strong><span>Chambres & Suites</span></div>
                <div class="stat-item"><strong>24/7</strong><span>Room Service & IPBX</span></div>
                <div class="stat-item"><strong>100%</strong><span>Sécurité Certifiée</span></div>
            </div>
        </div>
    </div>
</section>


<section class="section" id="chambres">
    <div class="section-header">
        <span>Hébergement</span>
        <h2>Nos Chambres & Suites</h2>
    </div>
    <div class="rooms-grid">
        <?php foreach ($chambres as $c): 
            $img =$images_chambres[$c['numero']] ?? $default_img
            ;
            $status_cls = ($c['statut'] === 'Disponible') ? 'status-dispo' : 'status-occ';
        ?>
        <div class="room-card">
            <div class="room-img">
                <img src="<?= $img ?>" alt="<?= htmlspecialchars($c['type']) ?>">
                <span class="badge-status <?= $status_cls ?>"><?= htmlspecialchars($c['statut']) ?></span>
            </div>
            <div class="room-body">
                <h3>Chambre <?= htmlspecialchars($c['numero']) ?> — <?= htmlspecialchars($c['type']) ?></h3>
                <p>Climatisation, Wi-Fi très haut débit, TV Smart 4K, coffre-fort et poste téléphonique direct.</p>
                <div class="room-footer">
                    <div class="price"><?= number_format($c['prix'], 0) ?> MAD <small>/ nuit</small></div>
                    <a href="#reserver" class="btn-book-room">Choisir</a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>


<section class="services-bg" id="services">
    <div class="section-header">
        <span>Prestations</span>
        <h2>Services & Équipements</h2>
    </div>
    <div class="services-grid">
        <div class="service-box">
            <div class="service-icon">🏊‍♂️</div>
            <h4>Piscine & Spa</h4>
            <p>Piscine extérieure chauffée toute l'année, hammam traditionnel et espace bien-être.</p>
        </div>
        <div class="service-box">
            <div class="service-icon">🍽️</div>
            <h4>Restaurant Gastronomique</h4>
            <p>Cuisine marocaine raffinée et spécialités internationales préparées par nos chefs.</p>
        </div>
        <div class="service-box">
            <div class="service-icon">📞</div>
            <h4>Téléphonie IPBX & Conciergerie</h4>
            <p>Ligne directe chambre-réception, réveil programmable et service d'étage instantané.</p>
        </div>
        <div class="service-box">
            <div class="service-icon">🛡️</div>
            <h4>Sécurité Incendie (SSI)</h4>
            <p>Détection intelligente, vidéosurveillance 24h/24 et parking privé sécurisé.</p>
        </div>
    </div>
</section>


<section class="section" id="contact">
    <div class="section-header">
        <span>Nous Trouver</span>
        <h2>Contact & Accès</h2>
    </div>
    <div class="contact-grid">
        <div class="contact-card">
            <h4>📍 Adresse</h4>
            <p>Avenue Mohammed VI, Quartier Hivernage, Marrakech</p>
        </div>
        <div class="contact-card">
            <h4>📞 Réception 24/7</h4>
            <p>+212693898233<br>Poste interne : #100</p>
        </div>
        <div class="contact-card">
            <h4>✉️ Email</h4>
            <p>contact@ownerhousseine-visitors</p>
        </div>
    </div>
</section>

<footer>
    <p>© 2026 <span>VISITORS HOTEL</span>. Tous droits réservés.</p>
</footer>

</body>
</html>