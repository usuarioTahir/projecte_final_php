<?php

session_start();
require 'includes/dades.php';
require 'includes/funcions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: registre.php');
    exit;
}

$nom   = netejar($_POST['nom']   ?? '');
$email = netejar($_POST['email'] ?? '');
$tipus = netejar($_POST['tipus'] ?? '');


$errors = [];

if (!validar_text($nom, 2)) {
    $errors[] = 'El nom és obligatori i ha de tenir com a mínim 2 caràcters.';
}

if (!validar_email($email)) {
    $errors[] = 'L\'adreça de correu electrònic no és vàlida.';
}

if (!validar_tipus($tipus)) {
    $errors[] = 'Has de seleccionar un tipus d\'usuari vàlid (admin, editor o visitant).';
}


foreach ($usuaris as $usuari_existent) {
    if (strtolower($usuari_existent['email']) === strtolower($email)) {
        $errors[] = 'Ja existeix un usuari amb aquest correu electrònic.';
        break;
    }
}

if (!empty($errors)) {
    
    $error = true;
} else {
    
    $nou_usuari = [
        'nom'   => $nom,
        'email' => $email,
        'tipus' => $tipus,
    ];
    $usuaris[] = $nou_usuari;

    
    $_SESSION['usuari'] = $nou_usuari;

    $error = false;
}
?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DatitosFurbol — Resultat del registre</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', sans-serif; background: #0f1117; color: #e0e0e0; min-height: 100vh; }
        header { background: linear-gradient(135deg, #1a1f2e, #2d3561); padding: 20px 40px; display: flex; align-items: center; justify-content: space-between; border-bottom: 2px solid #4a5568; }
        header h1 { font-size: 1.8rem; color: #63b3ed; }
        nav { background: #1a1f2e; padding: 12px 40px; border-bottom: 1px solid #2d3748; }
        nav a { color: #90cdf4; text-decoration: none; margin-right: 24px; font-weight: 600; font-size: 0.95rem; }
        nav a:hover { color: #fff; }
        main { max-width: 640px; margin: 40px auto; padding: 0 20px; }
        h2 { color: #90cdf4; margin-bottom: 24px; }

        
        .errors {
            background: #2d1515;
            border: 1px solid #fc8181;
            border-radius: 8px;
            padding: 20px 24px;
            margin-bottom: 24px;
        }
        .errors h3 { color: #fc8181; margin-bottom: 12px; }
        .errors ul { padding-left: 20px; }
        .errors li { color: #feb2b2; margin-bottom: 6px; font-size: 0.95rem; }

       
        .success {
            background: #1c4532;
            border: 1px solid #38a169;
            border-radius: 8px;
            padding: 24px;
            margin-bottom: 24px;
        }
        .success h3 { color: #68d391; margin-bottom: 12px; }
        .success p { color: #9ae6b4; margin-bottom: 6px; }

        
        .taula {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            font-size: 0.9rem;
        }
        .taula th {
            background: #2d3561;
            color: #90cdf4;
            padding: 10px 14px;
            text-align: left;
            border: 1px solid #4a5568;
        }
        .taula td {
            padding: 9px 14px;
            border: 1px solid #2d3748;
        }
        .fila-parell { background: #1a1f2e; }
        .fila-senar  { background: #161b27; }

        .missatge-info { color: #a0aec0; }

        .botons { display: flex; gap: 12px; margin-top: 24px; flex-wrap: wrap; }
        .btn {
            padding: 10px 20px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9rem;
        }
        .btn-primary { background: #2b6cb0; color: #fff; }
        .btn-primary:hover { background: #3182ce; }
        .btn-secondary { background: #2d3748; color: #e0e0e0; }
        .btn-secondary:hover { background: #4a5568; }

        footer { text-align: center; padding: 30px; color: #4a5568; font-size: 0.85rem; margin-top: 60px; }
    </style>
</head>
<body>

<?php require 'includes/capcalera.php'; ?>

<main>

    <?php if ($error): ?>

       
        <h2>❌ Error en el registre</h2>
        <div class="errors">
            <h3>S'han trobat els errors següents:</h3>
            <ul>
                <?php foreach ($errors as $e): ?>
                    <li><?= $e ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <div class="botons">
            <a href="registre.php" class="btn btn-primary">← Tornar al formulari</a>
            <a href="index.php" class="btn btn-secondary">🏠 Inici</a>
        </div>

    <?php else: ?>

        
        <h2>✅ Usuari registrat correctament</h2>
        <div class="success">
            <h3>Benvingut/da, <?= htmlspecialchars($nom) ?>!</h3>
            <p><strong>Email:</strong> <?= htmlspecialchars($email) ?></p>
            <p><strong>Tipus:</strong> <?= htmlspecialchars($tipus) ?></p>
            <p style="margin-top:10px;"><?= missatge_benvinguda($nom, $tipus) ?></p>
        </div>

        <h3 style="color:#90cdf4; margin-bottom:12px;">
            👥 Usuaris registrats (<?= count($usuaris) ?> en total)
        </h3>
        <?php mostrar_usuaris($usuaris); ?>

        <div class="botons">
            <a href="registre.php" class="btn btn-primary">+ Registrar un altre</a>
            <a href="index.php" class="btn btn-secondary">🏠 Inici</a>
        </div>

    <?php endif; ?>

</main>

<footer>DatitosFurbol &copy; 2025</footer>

</body>
</html>
