<?php

require_once __DIR__ . '/../config/Connexio.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/UserController.php';
require_once __DIR__ . '/../config/sessio.php';

iniciarSessio();

// Crear connexió
$conexion = new Connexio();
$connexio = $conexion->obtenirConnexio();

// Crear model i controlador
$user = new User($connexio);
$controller = new UserController($user);

// Gestionar login
$controller->gestionarLogin();
