<?php
// Sessió PRÒPIA d'aquest projecte (prjF1).
// No comparteix res amb altres projectes que hi hagi a localhost:
//   1) nom de cookie propi            -> no es barreja amb el PHPSESSID d'altres webs
//   2) la cookie només s'envia a les URL d'aquest projecte (path = BASE_URL)
//   3) carpeta pròpia per als fitxers de sessió -> el "garbage collector" d'un altre
//      projecte no pot esborrar les nostres sessions abans dels 40 minuts
//
// Totes les pàgines han de cridar iniciarSessio() en lloc de session_start().

require_once __DIR__ . '/config.php';

const SESSIO_NOM = 'PRJF1SESSID';
const SESSIO_DURADA = 40 * 60;   // 40 minuts d'inactivitat (en segons)

function iniciarSessio(): void
{
    // Es pot cridar des de diversos fitxers: si ja està iniciada, no fa res
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    session_name(SESSIO_NOM);

    // Carpeta pròpia (a la carpeta temporal del sistema, fora del projecte)
    $carpeta = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'prjf1_sessions';
    if (!is_dir($carpeta)) {
        @mkdir($carpeta, 0700, true);
    }
    if (is_dir($carpeta) && is_writable($carpeta)) {
        session_save_path($carpeta);
    }

    // Per defecte PHP pot esborrar sessions als 24 min (1440 s): menys de 40
    ini_set('session.gc_maxlifetime', (string) SESSIO_DURADA);
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');

    session_set_cookie_params([
        'lifetime' => 0,                           // cookie de sessió: dura mentre el navegador estigui obert
        'path'     => BASE_URL . '/',              // només per a aquest projecte
        'secure'   => !empty($_SERVER['HTTPS']),
        'httponly' => true,                        // JavaScript no pot llegir-la
        'samesite' => 'Lax',
    ]);

    session_start();

    // Caducitat per inactivitat: si fa més de 40 min de l'última petició, es tanca la sessió
    $ara = time();

    if (isset($_SESSION['ultima_activitat']) && ($ara - $_SESSION['ultima_activitat']) > SESSIO_DURADA) {
        $estavaLogat = isset($_SESSION['user_id']);

        $_SESSION = [];
        session_regenerate_id(true);

        if ($estavaLogat) {
            $_SESSION['avis_sessio'] = "La sessió ha caducat per inactivitat. Torna a iniciar sessió.";
        }
    }

    // Cada petició renova el comptador: són 40 min des de l'última activitat
    $_SESSION['ultima_activitat'] = $ara;
}

// Tanca la sessió: buida les dades, esborra la cookie i destrueix la sessió al servidor
function tancarSessio(): void
{
    $_SESSION = [];

    $p = session_get_cookie_params();
    setcookie(session_name(), '', [
        'expires'  => time() - 3600,
        'path'     => $p['path'],
        'domain'   => $p['domain'],
        'secure'   => $p['secure'],
        'httponly' => $p['httponly'],
        'samesite' => 'Lax',
    ]);

    session_destroy();
}
