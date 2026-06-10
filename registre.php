<?php

?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DatitosFurbol — Registre d'usuari</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', sans-serif; background: #0f1117; color: #e0e0e0; min-height: 100vh; }
        header { background: linear-gradient(135deg, #1a1f2e, #2d3561); padding: 20px 40px; display: flex; align-items: center; justify-content: space-between; border-bottom: 2px solid #4a5568; }
        header h1 { font-size: 1.8rem; color: #63b3ed; }
        nav { background: #1a1f2e; padding: 12px 40px; border-bottom: 1px solid #2d3748; }
        nav a { color: #90cdf4; text-decoration: none; margin-right: 24px; font-weight: 600; font-size: 0.95rem; }
        nav a:hover { color: #fff; }
        main { max-width: 520px; margin: 40px auto; padding: 0 20px; }
        h2 { color: #90cdf4; margin-bottom: 24px; }

        .form-box {
            background: #1a1f2e;
            border: 1px solid #2d3748;
            border-radius: 10px;
            padding: 32px;
        }
        .camp { margin-bottom: 20px; }
        label { display: block; margin-bottom: 6px; color: #a0aec0; font-size: 0.9rem; }
        input[type="text"],
        input[type="email"],
        select {
            width: 100%;
            padding: 10px 14px;
            background: #0f1117;
            border: 1px solid #4a5568;
            border-radius: 6px;
            color: #e0e0e0;
            font-size: 0.95rem;
        }
        input:focus, select:focus {
            outline: none;
            border-color: #63b3ed;
        }
        button[type="submit"] {
            width: 100%;
            padding: 12px;
            background: #2b6cb0;
            color: #fff;
            border: none;
            border-radius: 6px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s;
        }
        button[type="submit"]:hover { background: #3182ce; }

        .nota { color: #a0aec0; font-size: 0.82rem; margin-top: 6px; }
        footer { text-align: center; padding: 30px; color: #4a5568; font-size: 0.85rem; margin-top: 60px; }
    </style>
</head>
<body>

<?php require 'includes/capcalera.php'; ?>

<main>
    <h2>📝 Registre d'usuari</h2>

    <div class="form-box">
        
        <form action="processa_registre.php" method="POST">

            <div class="camp">
                <label for="nom">Nom complet *</label>
                <input type="text" id="nom" name="nom" placeholder="Ex: Joan Martínez" maxlength="80">
                <p class="nota">Mínim 2 caràcters.</p>
            </div>

            <div class="camp">
                <label for="email">Adreça de correu *</label>
                <input type="email" id="email" name="email" placeholder="joan@exemple.com" maxlength="100">
            </div>

            <div class="camp">
                <label for="tipus">Tipus d'usuari *</label>
                <select id="tipus" name="tipus">
                    <option value="">— Selecciona un tipus —</option>
                    <option value="admin">Administrador</option>
                    <option value="editor">Editor</option>
                    <option value="visitant">Visitant</option>
                </select>
            </div>

            <button type="submit">Registrar usuari</button>
        </form>
    </div>
</main>

<footer>DatitosFurbol &copy; 2025</footer>

</body>
</html>
