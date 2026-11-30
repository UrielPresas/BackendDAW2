<?php

require_once __DIR__ . '/../config/sessio.php';

iniciarSessio();

// Només es tanca la sessió amb un POST (el botó "Tancar sessió").
// Si algú obre aquesta URL a mà (GET), no passa res.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    tancarSessio();
}

header('Location: ' . BASE_URL . '/index.php');
exit;
