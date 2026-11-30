<!-- Missatges i resultats de les operacions -->
<?php

require_once __DIR__ . '/../../config/sessio.php';

// Iniciem la sessió (amb la configuració pròpia del projecte)
iniciarSessio();

// Recuperem les dades de la sessió
$id = $_SESSION['id'] ?? '';
$titol = $_SESSION['titol'] ?? '';
$cos = $_SESSION['cos'] ?? '';
$missatge = $_SESSION['missatge'] ?? '';
$resultado = $_SESSION['resultado'] ?? null;

// Eliminem les dades de sessió que ja hem recuperat
unset(
    $_SESSION['id'],
    $_SESSION['titol'],
    $_SESSION['cos'],
    $_SESSION['missatge'],
    $_SESSION['resultado']
);

// Si no hi ha cap resultat ni missatge, tornem al formulari
if ($missatge === '' && $resultado === null) {
    header('Location: ' . BASE_URL . '/index.php?accio=formulari');
    exit;
}

?>

<!DOCTYPE html>
<html lang="ca">

<head>
    <meta charset="UTF-8">
    <title>Resultat</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/styles.css">
</head>

<body>

    <h1><?= htmlspecialchars($missatge) ?></h1>

    <?php if ($resultado !== null): ?>

        <!-- Mostrem les dades de l'article consultat -->
        <p>ID: <?= htmlspecialchars((string) $resultado['id']) ?></p> <!-- El htmlspecialchars no es obligatori perque el ID es un numero, pero aqui es transforma en text per comprovar que no hi ha res raro. Pero es totalment ineccesari perque el id suposadament ha de ser autoIncremental pero millor assegurar. -->

        <p>Títol: <?= htmlspecialchars($resultado['titol']) ?></p>

        <p>Cos: <?= htmlspecialchars($resultado['cos']) ?></p>

    <?php elseif ($missatge === "Article esborrat correctament."): ?>

        <!-- Mostrem l'ID de l'article eliminat -->
        <p>ID de l'article esborrat: <?= htmlspecialchars((string) $id) ?></p>

    <?php else: ?>

        <!-- Mostrem les dades de l'article inserit o modificat -->
        <p>ID: <?= htmlspecialchars((string) $id) ?></p>

        <p>Títol: <?= htmlspecialchars($titol) ?></p>

        <p>Cos: <?= htmlspecialchars($cos) ?></p>

    <?php endif; ?>

    <br>

    <a href="<?= BASE_URL ?>/index.php?accio=formulari">Tornar al formulari</a>

</body>

</html>
