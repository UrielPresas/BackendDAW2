<?php
require_once __DIR__ . '/../../config/sessio.php';

iniciarSessio();

// Un usuari que ja ha iniciat sessió no necessita crear un compte nou
if (isset($_SESSION['user_id'])) {
    header('Location: ' . BASE_URL . '/index.php');
    exit;
}

// Errors i valors escrits que ens passa el controlador (només es mostren una vegada)
$errors = $_SESSION['errors_register'] ?? [];
$nickname = $_SESSION['nickname_register'] ?? '';
$email = $_SESSION['email_register'] ?? '';

unset(
    $_SESSION['errors_register'],
    $_SESSION['nickname_register'],
    $_SESSION['email_register']
);

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registre</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/styles.css">
</head>
<body>

    <h1><a href="<?= BASE_URL ?>/index.php">Main Page</a></h1>

    <div class="containerLogin">
        <h1>Crear cuenta</h1>

        <form action="<?= BASE_URL ?>/controladors/registerController.php" method="POST" novalidate>
            <label for="nickname">Nickname</label>
            <input 
                type="text" 
                id="nickname" 
                name="nickname" 
                placeholder="Introduce tu nombre" 
                value="<?= htmlspecialchars((string) $nickname)?>"
                required
            >

            <?php if(isset($errors['nickname'])): ?>
                <p><?= htmlspecialchars($errors['nickname']) ?></p>
            <?php endif; ?>

            <br><br>

            <label for="email">Correo electrónico</label>
            <input 
                type=
                "email" 
                id="email" 
                name="email" 
                placeholder="Introduce tu correo" 
                value="<?= htmlspecialchars((string) $email)?>"
                required
            >

            <?php if(isset($errors['email'])): ?>
                <p><?= htmlspecialchars($errors['email']) ?></p>
            <?php endif; ?>    

            <br><br>

            <label for="password">Contraseña</label>
            <input 
                type="password" 
                id="password" 
                name="password" 
                placeholder="Introduce tu contraseña"
                required
            >

            <?php if(isset($errors['password'])): ?>
                <p><?= htmlspecialchars($errors['password']) ?></p>
            <?php endif; ?>   

            <br><br>

            <label for="password2">Confirmar contraseña</label>
            <input 
                type="password" 
                id="password2" 
                name="password2" 
                placeholder="Repite tu contraseña" 
                required
            >

            <?php if(isset($errors['password2'])): ?>
                <p><?= htmlspecialchars($errors['password2']) ?></p>
            <?php endif; ?>   

            <br><br>

            <button type="submit" name="btn-enviarRegister">Registrarse</button>
        </form>

        <p>¿Ya tienes cuenta? <a href="<?= BASE_URL ?>/vistes/user/login.php">Inicia sesión</a></p>
    </div>

</body>
</html>