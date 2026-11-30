<?php

// Calcula automàticament la ruta URL de l'arrel del projecte (ex: /practica3)
// Es fa servir per a CSS, enllaços, formularis, redireccions i cookies.
if (!defined('BASE_URL')) {
    $arrelDocument = str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT']));
    $arrelProjecte = str_replace('\\', '/', dirname(__DIR__));
    define('BASE_URL', rtrim(substr($arrelProjecte, strlen($arrelDocument)), '/'));
}
