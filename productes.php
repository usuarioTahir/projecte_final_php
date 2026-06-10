<?php
// ============================================================
// productes.php — Catàleg complet de jugadors
// Generada amb arrays multidimensionals i funcions pròpies
// ============================================================
require 'includes/dades.php';
require 'includes/funcions.php';

// Calculem estadístiques generals amb les funcions de funcions.php
$total_valor = calcular_valor_total($jugadors);
$top         = jugador_top($jugadors);
$total       = count($jugadors);
?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DatitosFurbol — Catàleg de jugadors</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', sans-serif; background: #0f1117; color: #e0e0e0; min-height: 100vh; }
        header { background: linear-gradient(135deg, #1a1f2e, #2d3561); padding: 20px 40px; display: flex; align-items: center; justify-content: space-between; border-bottom: 2px solid #4a5568; }
        header h1 { font-size: 1.8rem; color: #63b3ed; }
        nav { background: #1a1f2e; padding: 12px 40px; border-bottom: 1px solid #2d3748; }
        nav a { color: #90cdf4; text-decoration: none; margin-right: 24px; font-weight: 600; font-size: 0.95rem; }
        nav a:hover { color: #fff; }
        main { max-width: 960px; margin: 40px auto; padding: 0 20px; }
        h2 { color: #90cdf4; margin-bottom: 8px; }
        h3 { color: #90cdf4; margin: 28px 0 12px; }

        /* Estadístiques superiors */
        .stats { display: flex; gap: 16px; flex-wrap: wrap; margin: 24px 0; }
        .stat { background: #1a1f2e; border: 1px solid #2d3748; border-radius: 8px; padding: 14px 20px; flex: 1; min-width: 140px; text-align: center; }
        .stat .xifra { font-size: 1.6rem; font-weight: 700; color: #63b3ed; }
        .stat .etiqueta { color: #a0aec0; font-size: 0.82rem; }

        /* Taula */
        .taula { width: 100%; border-collapse: collapse; font-size: 0.9rem; margin-top: 8px; }
        .taula th { background: #2d3561; color: #90cdf4; padding: 11px 14px; text-align: left; border: 1px solid #4a5568; }
        .taula td { padding: 10px 14px; border: 1px solid #2d3748; }
        .fila-parell { background: #1a1f2e; }
        .fila-senar  { background: #161b27; }
        .valoracio-alta   { color: #68d391; font-weight: 700; }
        .valoracio-mitjana { color: #f6e05e; }
        .valoracio-baixa  { color: #fc8181; }

        /* Per equip */
        .equip-section { margin-top: 36px; }
        .equip-title {
            background: #2d3561;
            padding: 10px 16px;
            border-radius: 6px;
            color: #90cdf4;
            font-weight: 700;
            margin-bottom: 12px;
        }

        .missatge-info { color: #a0aec0; }
        .botons { display: flex; gap: 12px; margin-top: 28px; flex-wrap: wrap; }
        .btn { padding: 10px 20px; border-radius: 6px; text-decoration: none; font-weight: 600; font-size: 0.9rem; }
        .btn-primary { background: #2b6cb0; color: #fff; }
        .btn-secondary { background: #2d3748; color: #e0e0e0; }
        footer { text-align: center; padding: 30px; color: #4a5568; font-size: 0.85rem; margin-top: 60px; }
    </style>
</head>
<body>

<?php require 'includes/capcalera.php'; ?>

<main>
    <h2>👥 Catàleg de jugadors</h2>
    
    <p class="missatge-info">
        Consulta el llistat complet de jugadors disponibles a la temporada <?= $temporada ?>, amb les seves estadístiques i valoracions.
    </p>
    <div class="stats">
        <div class="stat">
            <div class="xifra"><?= $total ?></div>
            <div class="etiqueta">Jugadors al catàleg</div>
        </div>
        <div class="stat">
            <div class="xifra"><?= $total_valor ?> M€</div>
            <div class="etiqueta">Valor total del mercat</div>
        </div>
        <?php if ($top): ?>
        <div class="stat">
            <div class="xifra"><?= number_format($top['valoracio'], 1) ?></div>
            <div class="etiqueta">Valoració màxima<br><small><?= htmlspecialchars($top['nom']) ?></small></div>
        </div>
        <?php endif; ?>
    </div>

    <h3>📋 Tots els jugadors</h3>
    <?php mostrar_jugadors($jugadors); ?>

    ->
    <?php
    
    $equips = [];
    foreach ($jugadors as $j) {
        if (!in_array($j['equip'], $equips)) {
            $equips[] = $j['equip'];
        }
    }
    sort($equips);
    ?>

    <h3>🏟️ Jugadors per equip</h3>
    <?php foreach ($equips as $nom_equip): ?>
        <div class="equip-section">
            <div class="equip-title">🏟️ <?= htmlspecialchars($nom_equip) ?></div>
            <table class="taula">
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Posició</th>
                        <th>Edat</th>
                        <th>Valoració</th>
                        <th>Preu (M€)</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $i = 0;
                
                for ($k = 0; $k < count($jugadors); $k++) {
                    $j = $jugadors[$k];
                    if ($j['equip'] !== $nom_equip) continue;

                    $classe = ($i % 2 === 0) ? 'fila-parell' : 'fila-senar';
                    $i++;

                    
                    if ($j['valoracio'] >= 9.0) {
                        $cv = 'valoracio-alta';
                    } elseif ($j['valoracio'] >= 8.0) {
                        $cv = 'valoracio-mitjana';
                    } else {
                        $cv = 'valoracio-baixa';
                    }

                    echo "<tr class=\"{$classe}\">";
                    echo '<td>' . htmlspecialchars($j['nom'])     . '</td>';
                    echo '<td>' . htmlspecialchars($j['posicio']) . '</td>';
                    echo '<td>' . $j['edat']                      . '</td>';
                    echo "<td class=\"{$cv}\">" . number_format($j['valoracio'], 1) . '</td>';
                    echo '<td>' . $j['preu']                      . ' M€</td>';
                    echo '</tr>';
                }
                ?>
                </tbody>
            </table>
        </div>
    <?php endforeach; ?>

    <div class="botons">
        <a href="formulari.php" class="btn btn-primary">🔍 Filtrar jugadors</a>
        <a href="index.php" class="btn btn-secondary">🏠 Inici</a>
    </div>

</main>

    <footer>DatitosFurbol &copy; 2025</footer>

</body>
</html>
