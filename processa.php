<?php
require 'includes/dades.php';
require 'includes/funcions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: formulari.php');
    exit;
}

$nom_jugador = netejar($_POST['nom_jugador'] ?? '');
$edat_max    = isset($_POST['edat_max']) && $_POST['edat_max'] !== ''
               ? (int) $_POST['edat_max']
               : null;
$equip       = netejar($_POST['equip'] ?? '');
$metode      = netejar($_POST['metode'] ?? 'post');

$resultats = [];

foreach ($jugadors as $jugador) {
    $coincideix = true;

    
    if ($nom_jugador !== '') {
        if (stripos($jugador['nom'], $nom_jugador) === false) {
            $coincideix = false;
        }
    }

    
    if ($edat_max !== null) {
        if ($jugador['edat'] > $edat_max) {
            $coincideix = false;
        }
    }


    if ($equip !== '') {
        if ($jugador['equip'] !== $equip) {
            $coincideix = false;
        }
    }

    if ($coincideix) {
        $resultats[] = $jugador;
    }
}


$total_jugadors = count($resultats);
$suma_valoracio = 0.0;
$suma_preu      = 0;

foreach ($resultats as $r) {
    $suma_valoracio += $r['valoracio'];
    $suma_preu      += $r['preu'];
}


$mitja_valoracio = $total_jugadors > 0 ? $suma_valoracio / $total_jugadors : 0;


$descompte   = $suma_preu > 300 ? $suma_preu * 0.10 : 0;
$preu_final  = $suma_preu - $descompte;
?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DatitosFurbol — Resultat de la consulta</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', sans-serif; background: #0f1117; color: #e0e0e0; min-height: 100vh; }
        header { background: linear-gradient(135deg, #1a1f2e, #2d3561); padding: 20px 40px; display: flex; align-items: center; justify-content: space-between; border-bottom: 2px solid #4a5568; }
        header h1 { font-size: 1.8rem; color: #63b3ed; }
        nav { background: #1a1f2e; padding: 12px 40px; border-bottom: 1px solid #2d3748; }
        nav a { color: #90cdf4; text-decoration: none; margin-right: 24px; font-weight: 600; font-size: 0.95rem; }
        nav a:hover { color: #fff; }
        main { max-width: 860px; margin: 40px auto; padding: 0 20px; }
        h2 { color: #90cdf4; margin-bottom: 24px; }
        h3 { color: #90cdf4; margin: 24px 0 12px; }

        .filtres-aplicats {
            background: #1a1f2e;
            border: 1px solid #2d3748;
            border-radius: 8px;
            padding: 16px 20px;
            margin-bottom: 24px;
            font-size: 0.9rem;
            color: #a0aec0;
        }
        .filtres-aplicats strong { color: #e0e0e0; }

        .taula { width: 100%; border-collapse: collapse; font-size: 0.9rem; }
        .taula th { background: #2d3561; color: #90cdf4; padding: 10px 14px; text-align: left; border: 1px solid #4a5568; }
        .taula td { padding: 9px 14px; border: 1px solid #2d3748; }
        .fila-parell { background: #1a1f2e; }
        .fila-senar  { background: #161b27; }
        .valoracio-alta   { color: #68d391; font-weight: 700; }
        .valoracio-mitjana { color: #f6e05e; }
        .valoracio-baixa  { color: #fc8181; }

        .stats-box {
            display: flex; gap: 16px; flex-wrap: wrap; margin-top: 24px;
        }
        .stat {
            background: #1a1f2e; border: 1px solid #2d3748;
            border-radius: 8px; padding: 14px 20px; flex: 1; min-width: 140px; text-align: center;
        }
        .stat .xifra { font-size: 1.6rem; font-weight: 700; color: #63b3ed; }
        .stat .etiqueta { color: #a0aec0; font-size: 0.82rem; }

        .missatge-info { color: #a0aec0; margin: 20px 0; }
        .missatge-ok { background: #1c4532; border: 1px solid #38a169; color: #9ae6b4; padding: 12px 20px; border-radius: 8px; margin-bottom: 16px; }
        .missatge-warn { background: #2d2015; border: 1px solid #ed8936; color: #fbd38d; padding: 12px 20px; border-radius: 8px; margin-bottom: 16px; }

        .botons { display: flex; gap: 12px; margin-top: 24px; flex-wrap: wrap; }
        .btn { padding: 10px 20px; border-radius: 6px; text-decoration: none; font-weight: 600; font-size: 0.9rem; }
        .btn-primary { background: #2b6cb0; color: #fff; }
        .btn-secondary { background: #2d3748; color: #e0e0e0; }

        footer { text-align: center; padding: 30px; color: #4a5568; font-size: 0.85rem; margin-top: 60px; }
    </style>
</head>
<body>

<?php require 'includes/capcalera.php'; ?>

<main>
    <h2>🔍 Resultat de la consulta</h2>

    
    <div class="filtres-aplicats">
        <strong>Filtres aplicats:</strong>
        Nom: <strong><?= $nom_jugador !== '' ? htmlspecialchars($nom_jugador) : '(cap)' ?></strong> ·
        Edat màx.: <strong><?= $edat_max !== null ? $edat_max . ' anys' : '(cap)' ?></strong> ·
        Equip: <strong><?= $equip !== '' ? htmlspecialchars($equip) : '(tots)' ?></strong> ·
        Mètode: <strong><?= strtoupper(htmlspecialchars($metode)) ?></strong>
    </div>

    <?php
   
    switch (true) {
        case $total_jugadors === 0:
            echo '<div class="missatge-warn">⚠️ No s\'han trobat jugadors amb els filtres indicats.</div>';
            break;
        case $total_jugadors === 1:
            echo '<div class="missatge-ok">✅ S\'ha trobat 1 jugador.</div>';
            break;
        case $total_jugadors <= 3:
            echo "<div class=\"missatge-ok\">✅ S'han trobat {$total_jugadors} jugadors.</div>";
            break;
        default:
            echo "<div class=\"missatge-ok\">✅ S'han trobat {$total_jugadors} jugadors. Catàleg ampli!</div>";
    }
    ?>

    <?php if ($total_jugadors > 0): ?>

        
        <?php mostrar_jugadors($resultats); ?>

      
        <h3>📊 Estadístiques de la selecció</h3>
        <div class="stats-box">
            <div class="stat">
                <div class="xifra"><?= $total_jugadors ?></div>
                <div class="etiqueta">Jugadors trobats</div>
            </div>
            <div class="stat">
                <div class="xifra"><?= number_format($mitja_valoracio, 2) ?></div>
                <div class="etiqueta">Valoració mitjana</div>
            </div>
            <div class="stat">
                <div class="xifra"><?= $suma_preu ?> M€</div>
                <div class="etiqueta">Valor total</div>
            </div>
            <?php if ($descompte > 0): ?>
            <div class="stat">
                <div class="xifra"><?= number_format($preu_final, 1) ?> M€</div>
                <div class="etiqueta">Amb descompte 10%<br>(selecció &gt; 300M€)</div>
            </div>
            <?php endif; ?>
        </div>

        <?php
     
        if ($mitja_valoracio >= 9.0) {
            echo '<p style="margin-top:16px; color:#68d391;">⭐ Selecció d\'elit! Valoració mitjana excepcional.</p>';
        } elseif ($mitja_valoracio >= 8.0) {
            echo '<p style="margin-top:16px; color:#f6e05e;">👍 Bona selecció. Jugadors de nivell alt.</p>';
        } else {
            echo '<p style="margin-top:16px; color:#a0aec0;">📋 Selecció estàndard.</p>';
        }
        ?>

    <?php endif; ?>

    <div class="botons">
        <a href="formulari.php" class="btn btn-primary">← Nova consulta</a>
        <a href="productes.php" class="btn btn-secondary">👥 Veure catàleg complet</a>
        <a href="index.php" class="btn btn-secondary">🏠 Inici</a>
    </div>

</main>

<footer>DatitosFurbol &copy; 2025</footer>

</body>
</html>
