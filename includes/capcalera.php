<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$usuari_actiu = $_SESSION['usuari'] ?? null;
?>
<header>
    <h1>⚽ DatitosFurbol</h1>
    <div class="header-right">
        <?php if ($usuari_actiu): ?>
            <div class="sessio-activa">
                <span class="dot-verd"></span>
                <div class="sessio-info">
                    <span class="sessio-nom"><?= htmlspecialchars($usuari_actiu['nom']) ?></span>
                    <span class="sessio-tipus"><?= htmlspecialchars($usuari_actiu['tipus']) ?></span>
                </div>
                <a href="logout.php" class="btn-logout">Sortir</a>
            </div>
        <?php else: ?>
            <span class="sessio-buida">Cap sessió activa</span>
        <?php endif; ?>
    </div>
</header>

<nav>
    <a href="index.php">🏠 Inici</a>
    <a href="registre.php">📝 Registrar usuari</a>
    <a href="formulari.php">🔍 Consultar jugador</a>
    <a href="productes.php">👥 Catàleg de jugadors</a>
</nav>

<style>
    header {
        background: linear-gradient(135deg, #1a1f2e, #2d3561);
        padding: 16px 40px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        border-bottom: 2px solid #4a5568;
    }
    header h1 { font-size: 1.8rem; color: #63b3ed; }
    .header-right { display: flex; align-items: center; }


    .sessio-activa {
        display: flex;
        align-items: center;
        gap: 10px;
        background: #1c4532;
        border: 1px solid #38a169;
        border-radius: 8px;
        padding: 8px 14px;
    }
    .dot-verd {
        width: 9px; height: 9px;
        background: #48bb78;
        border-radius: 50%;
        flex-shrink: 0;
        box-shadow: 0 0 6px #48bb78;
    }
    .sessio-info { display: flex; flex-direction: column; line-height: 1.2; }
    .sessio-nom   { color: #9ae6b4; font-weight: 700; font-size: 0.9rem; }
    .sessio-tipus { color: #68d391; font-size: 0.75rem; text-transform: capitalize; }

    .btn-logout {
        background: #2d6a4f;
        color: #9ae6b4;
        border: 1px solid #38a169;
        padding: 4px 10px;
        border-radius: 5px;
        font-size: 0.78rem;
        text-decoration: none;
        transition: background 0.2s;
    }
    .btn-logout:hover { background: #1c4532; color: #fff; }

   
    .sessio-buida {
        color: #4a5568;
        font-size: 0.85rem;
        font-style: italic;
    }

    nav {
        background: #1a1f2e;
        padding: 12px 40px;
        border-bottom: 1px solid #2d3748;
    }
    nav a {
        color: #90cdf4;
        text-decoration: none;
        margin-right: 24px;
        font-weight: 600;
        font-size: 0.95rem;
    }
    nav a:hover { color: #fff; }
</style>
