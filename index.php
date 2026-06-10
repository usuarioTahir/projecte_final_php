<?php

require 'includes/dades.php';
require 'includes/funcions.php';


$nom_portal    = "DatitosFurbol";  
$temporada     = 2025;           
$actiu         = true;          
$valoració_max = 10.0;           
?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($nom_portal) ?> — Inici</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', sans-serif; background: #0f1117; color: #e0e0e0; min-height: 100vh; }
        main { max-width: 960px; margin: 40px auto; padding: 0 20px; }
        .cards { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-top: 30px; }
        .card { background: #1a1f2e; border: 1px solid #2d3748; border-radius: 10px; padding: 24px; text-align: center; transition: transform 0.2s, border-color 0.2s; }
        .card:hover { transform: translateY(-4px); border-color: #63b3ed; }
        .card .icona { font-size: 2.5rem; margin-bottom: 12px; }
        .card h3 { color: #90cdf4; margin-bottom: 8px; }
        .card p { color: #a0aec0; font-size: 0.9rem; margin-bottom: 16px; }
        .card a { display: inline-block; background: #2b6cb0; color: #fff; padding: 8px 20px; border-radius: 6px; text-decoration: none; font-size: 0.9rem; }
        .card a:hover { background: #3182ce; }
        .stats { display: flex; gap: 20px; margin-top: 30px; flex-wrap: wrap; }
        .stat-box { background: #1a1f2e; border: 1px solid #2d3748; border-radius: 8px; padding: 16px 24px; flex: 1; min-width: 140px; text-align: center; }
        .stat-box .xifra { font-size: 2rem; font-weight: 700; color: #63b3ed; }
        .stat-box .etiqueta { color: #a0aec0; font-size: 0.85rem; }
        .debug-box { background: #1a1f2e; border: 1px solid #4a5568; border-radius: 8px; padding: 16px; margin-top: 30px; font-size: 0.8rem; color: #a0aec0; }
        .debug-box pre { margin-top: 8px; overflow-x: auto; }
        footer { text-align: center; padding: 30px; color: #4a5568; font-size: 0.85rem; margin-top: 60px; }
    </style>
</head>
<body>

<?php require 'includes/capcalera.php'; ?>

<main>
    <h2 style="color:#90cdf4;">Benvingut al portal esportiu</h2>
    <p style="color:#a0aec0; margin-top:8px;">
        Gestiona usuaris, consulta jugadors i explora el catàleg de la temporada <?= $temporada ?>.
    </p>

    <div class="cards">
        <div class="card">
            <div class="icona">📝</div>
            <h3>Registrar usuari</h3>
            <p>Alta de nous usuaris al sistema amb validació de dades.</p>
            <a href="registre.php">Anar al registre</a>
        </div>
        <div class="card">
            <div class="icona">🔍</div>
            <h3>Consultar jugador</h3>
            <p>Cerca un jugador per nom o filtra per edat i equip.</p>
            <a href="formulari.php">Fer consulta</a>
        </div>
        <div class="card">
            <div class="icona">👥</div>
            <h3>Catàleg de jugadors</h3>
            <p>Llistat complet de jugadors amb valoració i preu de mercat.</p>
            <a href="productes.php">Veure catàleg</a>
        </div>
    </div>

   
    <h3 style="margin-top:36px; color:#90cdf4;">📊 Estadístiques del portal</h3>
    <div class="stats">
        <div class="stat-box">
            <div class="xifra"><?= count($jugadors) ?></div>
            <div class="etiqueta">Jugadors al catàleg</div>
        </div>
        <div class="stat-box">
            <div class="xifra"><?= calcular_valor_total($jugadors) ?> M€</div>
            <div class="etiqueta">Valor total del catàleg</div>
        </div>
        <?php $top = jugador_top($jugadors); if ($top): ?>
        <div class="stat-box">
            <div class="xifra"><?= number_format($top['valoracio'], 1) ?></div>
            <div class="etiqueta">Valoració màxima<br><small><?= htmlspecialchars($top['nom']) ?></small></div>
        </div>
        <?php endif; ?>
    </div>

    <div class="debug-box">
        <strong>🔧 Demostració de tipus de dades (var_dump):</strong>
        <pre><?php
            echo "nom_portal    → "; var_dump($nom_portal);
            echo "temporada     → "; var_dump($temporada);
            echo "actiu         → "; var_dump($actiu);
            echo "valoració_max → "; var_dump($valoració_max);
            $temporada_text = (string) $temporada;
            echo "temporada (string) → "; var_dump($temporada_text);
        ?></pre>
    </div>
</main>

<footer><?= htmlspecialchars($nom_portal) ?> &copy; <?= $temporada ?> · Projecte final</footer>
</body>
</html>
