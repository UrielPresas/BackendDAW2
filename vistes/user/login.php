<?php
require_once __DIR__ . '/../../config/sessio.php';

iniciarSessio();

// Un usuari que ja ha iniciat sessió no necessita veure el login
if (isset($_SESSION['user_id'])) {
    header('Location: ' . BASE_URL . '/index.php');
    exit;
}

// Errors i valor escrit que ens passa el controlador (només es mostren una vegada)
$errors = $_SESSION['errors_login'] ?? [];
$usuari = $_SESSION['usuari_login'] ?? '';
$avis = $_SESSION['avis_sessio'] ?? '';

unset($_SESSION['errors_login'], $_SESSION['usuari_login'], $_SESSION['avis_sessio']);
?>
<!DOCTYPE html>
<html lang="ca">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/styles.css">
</head>

<body>

    <h1><a href="<?= BASE_URL ?>/index.php">Main Page</a></h1>

    <div class="containerLogin">
        <h1>Iniciar sesión</h1>

        <?php if ($avis !== ''): ?>
            <p><?= htmlspecialchars($avis) ?></p>
        <?php endif; ?>

        <?php if (isset($errors['general'])): ?>
            <p><?= htmlspecialchars($errors['general']) ?></p>
        <?php endif; ?>

        <form action="<?= BASE_URL ?>/controladors/loginController.php" method="POST" novalidate>
            <label for="usuari">Nickname o correo electrónico</label>
            <input type="text" id="usuari" name="usuari" placeholder="Introduce tu nickname o correo"
                value="<?= htmlspecialchars((string) $usuari) ?>" required>

            <?php if (isset($errors['usuari'])): ?>
                <p><?= htmlspecialchars($errors['usuari']) ?></p>
            <?php endif; ?>

            <br><br>

            <label for="password">Contraseña</label>
            <input type="password" id="password" name="password" placeholder="Introduce tu contraseña" required>

            <?php if (isset($errors['password'])): ?>
                <p><?= htmlspecialchars($errors['password']) ?></p>
            <?php endif; ?>

            <br><br>

            <button type="submit" name="btn-enviarLogin">Entrar</button>
        </form>

        <p>¿No tienes cuenta? <a href="<?= BASE_URL ?>/vistes/user/register.php">Registrat</a></p>
    </div>

</body>

</html>