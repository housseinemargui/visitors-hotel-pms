<?php
session_start();
require 'config.php';


$ADMIN_USER = "admin";
$ADMIN_PASS = admin;


if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: admin.php");
    exit;
}


$login_error = "";
if (isset($_POST['login_btn'])) {
    $user = $_POST['username'] ?? '';
    $pass = $_POST['password'] ?? '';

    if ($user === $ADMIN_USER && $pass === $ADMIN_PASS) {
        $_SESSION['admin_logged_in'] = true;
        header("Location: admin.php");
        exit;
    } else {
        $login_error = "Identifiant ou mot de passe incorrect.";
    }
}


if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true):
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion Réception — Visitors Hotel</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body {
            background: #1a2634;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            background: #ffffff;
            padding: 40px 35px;
            border-radius: 10px;
            width: 100%;
            max-width: 400px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.3);
            text-align: center;
        }
        .login-card h2 { color: #1a2634; margin-bottom: 8px; }
        .login-card p { color: #6c757d; font-size: 0.9rem; margin-bottom: 25px; }
        .form-group { text-align: left; margin-bottom: 18px; }
        .form-group label { display: block; font-size: 0.85rem; font-weight: 700; color: #1a2634; margin-bottom: 6px; }
        .form-group input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 0.95rem;
        }
        .btn-login {
            width: 100%;
            background: #c59d5f;
            color: #fff;
            border: none;
            padding: 13px;
            border-radius: 6px;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            margin-top: 10px;
        }
        .btn-login:hover { background: #b0884a; }
        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 10px;
            border-radius: 5px;
            font-size: 0.85rem;
            margin-bottom: 15px;
        }
        .back-link { display: inline-block; margin-top: 20px; color: #1a2634; text-decoration: none; font-size: 0.85rem; }
    </style>
</head>
<body>
    <div class="login-card">
        <h2>🏨 Visitors Hotel</h2>
        <p>Espace Réservé à la Réception & Administration</p>
        <?php if ($login_error): ?>
            <div class="error"><?= $login_error ?></div>
        <?php endif; ?>
        <form method="POST">
            <div class="form-group">
                <label>Identifiant</label>
                <input type="text" name="username" placeholder="admin" required>
            </div>
            <div class="form-group">
                <label>Mot de passe</label>
                <input type="password" name="password" placeholder="••••••••" required>
            </div>
            <button type="submit" name="login_btn" class="btn-login">Se connecter</button>
        </form>
        <a href="index.php" class="back-link">← Retour au site client</a>
    </div>
</body>
</html>
<?php
exit; 
endif;




if (isset($_GET['res_id']) && isset($_GET['statut'])) {
    $stmt = $pdo->prepare("UPDATE reservations SET statut = ? WHERE id = ?");
    $stmt->execute([$_GET['statut'], $_GET['res_id']]);
    header("Location: admin.php");
    exit;
}


if (isset($_POST['update_chambre'])) {
    $stmt = $pdo->prepare("UPDATE chambres SET statut = ? WHERE id = ?");
    $stmt->execute([$_POST['statut_chambre'], $_POST['chambre_id']]);
    header("Location: admin.php");
    exit;
}


if (isset($_POST['ajouter_log'])) {
    $stmt = $pdo->prepare("INSERT INTO logs_hotel (categorie, zone_chambre, description) VALUES (?, ?, ?)");
    $stmt->execute([$_POST['categorie'], $_POST['zone_chambre'], $_POST['description']]);
    header("Location: admin.php");
    exit;
}


if (isset($_GET['resolve_log'])) {
    $stmt = $pdo->prepare("UPDATE logs_hotel SET statut = 'Résolu / OK' WHERE id = ?");
    $stmt->execute([$_GET['resolve_log']]);
    header("Location: admin.php");
    exit;
}


$reservations = $pdo->query("SELECT * FROM reservations ORDER BY id DESC")->fetchAll();
$chambres = $pdo->query("SELECT * FROM chambres ORDER BY numero ASC")->fetchAll();
$logs = $pdo->query("SELECT * FROM logs_hotel ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>PMS Visitors Hotel — Système de Gestion</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { background: #f0f2f5; color: #2c3e50; }
        header { background: #1a2634; color: #fff; padding: 18px 30px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; }
        .nav-links { display: flex; gap: 20px; align-items: center; }
        header a { color: #c59d5f; text-decoration: none; font-weight: bold; }
        .btn-logout { background: #dc3545; color: #fff !important; padding: 7px 14px; border-radius: 5px; font-size: 0.85rem; }
        .container { max-width: 1250px; margin: 30px auto; padding: 0 20px; }
        
        .card { background: #fff; border-radius: 8px; padding: 25px; margin-bottom: 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.06); }
        h2 { margin-bottom: 18px; color: #1a2634; border-bottom: 2px solid #f0f2f5; padding-bottom: 10px; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { padding: 12px 15px; text-align: left; border-bottom: 1px solid #eee; font-size: 0.92rem; }
        th { background: #f8f9fa; color: #1a2634; }
        
        .badge { padding: 5px 10px; border-radius: 15px; font-size: 0.8rem; font-weight: bold; }
        .bg-green { background: #d4edda; color: #155724; }
        .bg-yellow { background: #fff3cd; color: #856404; }
        .bg-red { background: #f8d7da; color: #721c24; }
        .bg-blue { background: #d1ecf1; color: #0c5460; }

        .btn { padding: 6px 12px; border-radius: 4px; text-decoration: none; font-size: 0.85rem; font-weight: 600; border: none; cursor: pointer; }
        .btn-ok { background: #28a745; color: #fff; }
        .btn-no { background: #dc3545; color: #fff; }
        .btn-primary { background: #1a2634; color: #fff; padding: 10px 18px; }

        .rooms-status-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 15px; }
        .room-box { border: 1px solid #ddd; padding: 15px; border-radius: 8px; background: #fafafa; }
        .room-box select { width: 100%; padding: 6px; margin: 10px 0; border-radius: 4px; }

        .form-inline { display: grid; grid-template-columns: 1fr 1fr 2fr auto; gap: 10px; margin-bottom: 20px; }
        .form-inline input, .form-inline select { padding: 10px; border: 1px solid #ccc; border-radius: 5px; }
    </style>
</head>
<body>

<header>
    <div><strong>🏨 VISITORS HOTEL — PMS & SUPERVISION TECHNIQUE</strong></div>
    <div class="nav-links">
        <a href="index.php">← Site Client</a>
        <a href="?logout=1" class="btn-logout">Déconnexion</a>
    </div>
</header>

<div class="container">

    
    <div class="card">
        <h2>📅 Gestion des Réservations (Booking)</h2>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Client</th>
                    <th>Téléphone</th>
                    <th>Chambre</th>
                    <th>Arrivée → Départ</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($reservations as $r): ?>
                <tr>
                    <td>#<?= $r['id'] ?></td>
                    <td><strong><?= htmlspecialchars($r['nom_client']) ?></strong></td>
                    <td><?= htmlspecialchars($r['telephone']) ?></td>
                    <td><?= htmlspecialchars($r['type_chambre']) ?></td>
                    <td><?= $r['date_arrivee'] ?> au <?= $r['date_depart'] ?></td>
                    <td>
                        <?php
                        $cls = 'bg-yellow';
                        if ($r['statut'] == 'Confirmée') $cls = 'bg-green';
                        if ($r['statut'] == 'Annulée') $cls = 'bg-red';
                        ?>
                        <span class="badge <?= $cls ?>"><?= $r['statut'] ?></span>
                    </td>
                    <td>
                        <a href="?res_id=<?= $r['id'] ?>&statut=Confirmée" class="btn btn-ok">Confirmer</a>
                        <a href="?res_id=<?= $r['id'] ?>&statut=Annulée" class="btn btn-no">Annuler</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

   
    <div class="card">
        <h2>🔑 État des Chambres en Temps Réel</h2>
        <div class="rooms-status-grid">
            <?php foreach ($chambres as $c): ?>
            <div class="room-box">
                <strong>Chambre <?= $c['numero'] ?></strong><br>
                <small><?= $c['type'] ?> (<?= $c['prix'] ?> MAD)</small><br><br>
                <?php
                $c_cls = 'bg-green';
                if ($c['statut'] == 'Occupée') $c_cls = 'bg-red';
                if ($c['statut'] == 'Nettoyage') $c_cls = 'bg-yellow';
                ?>
                <span class="badge <?= $c_cls ?>"><?= $c['statut'] ?></span>

                <form method="POST">
                    <input type="hidden" name="chambre_id" value="<?= $c['id'] ?>">
                    <select name="statut_chambre">
                        <option value="Disponible" <?= $c['statut']=='Disponible'?'selected':'' ?>>Disponible</option>
                        <option value="Occupée" <?= $c['statut']=='Occupée'?'selected':'' ?>>Occupée</option>
                        <option value="Nettoyage" <?= $c['statut']=='Nettoyage'?'selected':'' ?>>Nettoyage</option>
                    </select>
                    <button type="submit" name="update_chambre" class="btn btn-primary" style="width:100%;">Mettre à jour</button>
                </form>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    
    <div class="card">
        <h2>🚨 Supervision Téléphonie (IPBX) & Sécurité Incendie (SSI)</h2>
        
        <form method="POST" class="form-inline">
            <select name="categorie" required>
                <option value="Téléphonie / Room Service">📞 Téléphonie / Room Service</option>
                <option value="Sécurité Incendie (SSI)">🔥 Sécurité Incendie (SSI)</option>
            </select>
            <input type="text" name="zone_chambre" placeholder="Ex: Chambre 201 ou Zone SSI 1" required>
            <input type="text" name="description" placeholder="Détail (ex: Réveil 8h, Test sirène, Panne poste...)" required>
            <button type="submit" name="ajouter_log" class="btn btn-primary">+ Enregistrer</button>
        </form>

        <table>
            <thead>
                <tr>
                    <th>Système</th>
                    <th>Zone / Poste</th>
                    <th>Description</th>
                    <th>Date / Heure</th>
                    <th>État</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($logs as $l): ?>
                <tr>
                    <td>
                        <span class="badge <?= strpos($l['categorie'], 'Incendie') !== false ? 'bg-red' : 'bg-blue' ?>">
                            <?= $l['categorie'] ?>
                        </span>
                    </td>
                    <td><strong><?= htmlspecialchars($l['zone_chambre']) ?></strong></td>
                    <td><?= htmlspecialchars($l['description']) ?></td>
                    <td><?= $l['created_at'] ?></td>
                    <td>
                        <span class="badge <?= $l['statut'] == 'Résolu / OK' ? 'bg-green' : 'bg-yellow' ?>">
                            <?= $l['statut'] ?>
                        </span>
                    </td>
                    <td>
                        <?php if ($l['statut'] != 'Résolu / OK'): ?>
                            <a href="?resolve_log=<?= $l['id'] ?>" class="btn btn-ok">Marquer OK</a>
                        <?php else: ?>
                            ✓ Traité
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

</div>

</body>
</html>