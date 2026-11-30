<?php

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/sessio.php';

iniciarSessio();
require_once __DIR__ . '/config/Connexio.php';
require_once __DIR__ . '/models/Article.php';
require_once __DIR__ . '/controladors/ArticleController.php';

$connexio = new Connexio();
$article = new Article($connexio->obtenirConnexio());
$controller = new ArticleController($article);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller->gestionarCRUD();

} elseif (isset($_GET['accio']) && $_GET['accio'] === 'guardarLimit') {
    $controller->guardarArticlesPerPagina();

} elseif (($_GET['accio'] ?? '') === 'formulari') {
    if (!isset($_SESSION['user_id'])) {
        header('Location: ' . BASE_URL . '/vistes/user/login.php');
        exit;
    }
    require __DIR__ . '/vistes/articles/main.php';
    exit;

} elseif ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $controller->index();

} else {
    http_response_code(405);
    echo 'Mètode no permès';
}
