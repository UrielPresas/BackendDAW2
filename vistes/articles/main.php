<?php

require_once __DIR__ . '/../../config/sessio.php';

iniciarSessio();

$errors = $_SESSION['errors'] ?? [];
$id = $_SESSION['id'] ?? '';
$titol = $_SESSION['titol'] ?? '';
$cos = $_SESSION['cos'] ?? '';

// Evitem que els errors i les dades antigues es mantinguin
unset(
    $_SESSION['errors'],
    $_SESSION['id'],
    $_SESSION['titol'],
    $_SESSION['cos']
);
?>

<!DOCTYPE html>
<html lang="ca">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestió d'articles</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/styles.css">
</head>

<body>
    <h1>Gestió d'articles</h1>

    <form action="<?= BASE_URL ?>/index.php" method="POST">

        <label for="id">ID de l'article:</label>
        <input
            type="number"
            id="id"
            name="id"
            min="1"
            value="<?= htmlspecialchars((string) $id) ?>"
        >

        <?php if (isset($errors['id'])): ?>
            <p><?= htmlspecialchars($errors['id']) ?></p>
        <?php endif; ?>

        <br><br>

        <label for="titol">Títol:</label>
        <input
            type="text"
            id="titol"
            name="titol"
            value="<?= htmlspecialchars((string) $titol) ?>"
        >

        <?php if (isset($errors['titol'])): ?>
            <p><?= htmlspecialchars($errors['titol']) ?></p>
        <?php endif; ?>

        <br><br>

        <label for="cos">Cos:</label>
        <textarea id="cos" name="cos"><?= htmlspecialchars((string) $cos) ?></textarea>

        <?php if (isset($errors['cos'])): ?>
            <p><?= htmlspecialchars($errors['cos']) ?></p>
        <?php endif; ?>

        <br><br>

        <button type="submit" name="btn-enviar">Inserir</button>
        <button type="submit" name="btn-modificar">Modificar</button>
        <button type="submit" name="btn-esborrar">Esborrar</button>
        <button type="submit" name="btn-consultar">Consultar</button>

    </form>

    <br>

    <a href="<?= BASE_URL ?>/index.php">Tornar al llistat d'articles</a>

</body>
</html>