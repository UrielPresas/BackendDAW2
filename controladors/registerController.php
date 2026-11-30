<?php

require_once __DIR__ . '/../config/Connexio.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/UserController.php';
require_once __DIR__ . '/../config/sessio.php';

iniciarSessio();

// Crear conexión
$conexion = new Connexio();
$connexio = $conexion->obtenirConnexio();

// Crear modelo
$user = new User($connexio);

// Crear controlador
$controller = new UserController($user);

// Gestionar registro
$controller->gestionarCRUD();