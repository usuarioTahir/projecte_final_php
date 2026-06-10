<?php
// ============================================================
// formulari.php — Formulari de consulta de jugadors
// Practica GET i POST, condicions i filtres
// ============================================================
?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DatitosFurbol — Consultar jugador</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', sans-serif; background: #0f1117; color: #e0e0e0; min-height: 100vh; }
        header { background: linear-gradient(135deg, #1a1f2e, #2d3561); padding: 20px 40px; display: flex; align-items: center; justify-content: space-between; border-bottom: 2px solid #4a5568; }
        header h1 { font-size: 1.8rem; color: #63b3ed; }
        nav { background: #1a1f2e; padding: 12px 40px; border-bottom: 1px solid #2d3748; }
        nav a { color: #90cdf4; text-decoration: none; margin-right: 24px; font-weight: 600; font-size: 0.95rem; }
        nav a:hover { color: #fff; }
        main { max-width: 560px; margin: 40px auto; padding: 0 20px; }
        h2 { color: #90cdf4; margin-bottom: 24px; }

        .form-box { background: #1a1f2e; border: 1px solid #2d3748; border-radius: 10px; padding: 32px; }
        .camp { margin-bottom: 20px; }
        label { display: block; margin-bottom: 6px; color: #a0aec0; font-size: 0.9rem; }
        input[type="text"], input[type="number"], select {
            width: 100%; padding: 10px 14px; background: #0f1117;
            border: 1px solid #4a5568; border-radius: 6px; color: #e0e0e0; font-size: 0.95rem;
        }
        input:focus, select:focus { outline: none; border-color: #63b3ed; }

        .fila-metode { display: flex; gap: 20px; align-items: center; margin-bottom: 24px; }
        .fila-metode label { color: #a0aec0; font-size: 0.9rem; margin-bottom: 0; cursor: pointer; }
        .fila-metode input[type="radio"] { accent-color: #63b3ed; }

        button[type="submit"] {
            width: 100%; padding: 12px; background: #2b6cb0;
            color: #fff; border: none; border-radius: 6px;
            font-size: 1rem; font-weight: 600; cursor: pointer; transition: background 0.2s;
        }
        button[type="submit"]:hover { background: #3182ce; }
        .nota { color: #a0aec0; font-size: 0.82rem; margin-top: 6px; }
        footer { text-align: center; padding: 30px; color: #4a5568; font-size: 0.85rem; margin-top: 60px; }
    </style>
</head>
<body>

<?php require 'includes/capcalera.php'; ?>

<main>
    <h2>🔍 Consultar jugador</h2>

    <div class="form-box">
        <!--
            Aquest formulari permet triar entre GET i POST.
            Serveix per practicar ambdós mètodes i condicions a processa.php.
        -->
        <form action="processa.php" method="POST">

            <!-- Elecció del mètode (per demostrar GET/POST) -->
            <div class="camp">
                <label>Mètode d'enviament:</label>
                <div class="fila-metode">
                    <label><input type="radio" name="metode" value="post" checked> POST</label>
                    <label><input type="radio" name="metode" value="get">  GET (simulat)</label>
                </div>
                <p class="nota">El formulari sempre envia per POST; el camp "mètode" és per il·lustrar la diferència.</p>
            </div>

            <div class="camp">
                <label for="nom_jugador">Nom del jugador (opcional)</label>
                <input type="text" id="nom_jugador" name="nom_jugador" placeholder="Ex: Pedri">
            </div>

            <div class="camp">
                <label for="edat_max">Edat màxima (opcional)</label>
                <input type="number" id="edat_max" name="edat_max" min="15" max="45" placeholder="Ex: 25">
                <p class="nota">Mostra jugadors menors o iguals a aquesta edat.</p>
            </div>

            <div class="camp">
                <label for="equip">Filtrar per equip (opcional)</label>
                <select id="equip" name="equip">
                    <option value="">— Tots els equips —</option>
                    <option value="FC Barcelona">FC Barcelona</option>
                    <option value="Manchester City">Manchester City</option>
                    <option value="Arsenal">Arsenal</option>
                    <option value="Chelsea">Chelsea</option>
                    <option value="Liverpool">Liverpool</option>
                    <option value="Manchester United">Manchester United</option>
                </select>
            </div>

            <button type="submit">Cercar jugadors</button>
        </form>
    </div>
</main>

<footer>DatitosFurbol &copy; 2025</footer>

</body>
</html>
