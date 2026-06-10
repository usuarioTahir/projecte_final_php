<?php

/**

 *
 * @param string $valor  El valor del camp
 * @param int    $minim  Longitud mínima requerida
 * @return bool  true si és vàlid, false si no
 */
function validar_text(string $valor, int $minim = 2): bool
{
    $valor = trim($valor);
    return strlen($valor) >= $minim;
}

/**
 e.
 *
 * @param string $email
 * @return bool
 */
function validar_email(string $email): bool
{
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 *
 *
 * @param string $tipus
 * @return bool
 */
function validar_tipus(string $tipus): bool
{
    $tipus_permesos = ['admin', 'editor', 'visitant'];
    return in_array($tipus, $tipus_permesos);
}

/**
 * 
 *
 * @param string $valor
 * @return string
 */
function netejar(string $valor): string
{
    return htmlspecialchars(trim($valor), ENT_QUOTES, 'UTF-8');
}

/**
 * 
 *
 * @param array $usuaris  Array d'usuaris
 * @return void
 */
function mostrar_usuaris(array $usuaris): void
{
    if (empty($usuaris)) {
        echo '<p class="missatge-info">No hi ha usuaris registrats.</p>';
        return;
    }

    echo '<table class="taula">';
    echo '<thead><tr><th>#</th><th>Nom</th><th>Email</th><th>Tipus</th></tr></thead>';
    echo '<tbody>';

    foreach ($usuaris as $i => $usuari) {
        // Alternem color de fila per llegibilitat
        $classe = ($i % 2 === 0) ? 'fila-parell' : 'fila-senar';
        echo "<tr class=\"{$classe}\">";
        echo '<td>' . ($i + 1) . '</td>';
        echo '<td>' . netejar($usuari['nom'])   . '</td>';
        echo '<td>' . netejar($usuari['email']) . '</td>';
        echo '<td>' . netejar($usuari['tipus']) . '</td>';
        echo '</tr>';
    }

    echo '</tbody></table>';
}

/**
 *
 *
 * @param array $jugadors  Array multidimensional de jugadors
 * @return void
 */
function mostrar_jugadors(array $jugadors): void
{
    if (empty($jugadors)) {
        echo '<p class="missatge-info">No hi ha jugadors disponibles.</p>';
        return;
    }

    echo '<table class="taula">';
    echo '<thead><tr>
            <th>#</th>
            <th>Nom</th>
            <th>Equip</th>
            <th>Posició</th>
            <th>Edat</th>
            <th>Valoració</th>
            <th>Preu (M€)</th>
          </tr></thead>';
    echo '<tbody>';

    foreach ($jugadors as $i => $jugador) {
        $classe = ($i % 2 === 0) ? 'fila-parell' : 'fila-senar';

        // 
        if ($jugador['valoracio'] >= 9.0) {
            $classe_val = 'valoracio-alta';
        } elseif ($jugador['valoracio'] >= 8.0) {
            $classe_val = 'valoracio-mitjana';
        } else {
            $classe_val = 'valoracio-baixa';
        }

        echo "<tr class=\"{$classe}\">";
        echo '<td>' . ($i + 1) . '</td>';
        echo '<td>' . netejar($jugador['nom'])     . '</td>';
        echo '<td>' . netejar($jugador['equip'])   . '</td>';
        echo '<td>' . netejar($jugador['posicio']) . '</td>';
        echo '<td>' . (int)$jugador['edat']        . '</td>';
        echo "<td class=\"{$classe_val}\">" . number_format($jugador['valoracio'], 1) . '</td>';
        echo '<td>' . (int)$jugador['preu']        . ' M€</td>';
        echo '</tr>';
    }

    echo '</tbody></table>';
}

/**
 *
 *
 * @param array $jugadors
 * @return float
 */
function calcular_valor_total(array $jugadors): float
{
    $total = 0.0;
    foreach ($jugadors as $jugador) {
        $total += $jugador['preu'];
    }
    return $total;
}

/**
 * 
 *
 * @param array $jugadors
 * @return array|null
 */
function jugador_top(array $jugadors): ?array
{
    if (empty($jugadors)) return null;

    $top = $jugadors[0];
    foreach ($jugadors as $jugador) {
        if ($jugador['valoracio'] > $top['valoracio']) {
            $top = $jugador;
        }
    }
    return $top;
}

/**
 * 
 *
 * @param string $nom
 * @param string $tipus
 * @return string
 */
function missatge_benvinguda(string $nom, string $tipus): string
{
    switch ($tipus) {
        case 'admin':
            return "Benvingut/da, <strong>{$nom}</strong>! Tens accés complet al sistema.";
        case 'editor':
            return "Hola, <strong>{$nom}</strong>! Pots editar i afegir contingut.";
        default:
            return "Hola, <strong>{$nom}</strong>! Pots consultar el catàleg de jugadors.";
    }
}
