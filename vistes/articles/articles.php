<?php
require_once __DIR__ . '/../../config/config.php';

// Missatge d'un sol ús (p. ex. "La sessió ha caducat")
$avisSessio = $_SESSION['avis_sessio'] ?? '';
unset($_SESSION['avis_sessio']);
?>
<!-- Llistat de articles i controls de paginació -->
<!DOCTYPE html>
<html lang="ca">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Llistat d'articles</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/styles.css">
</head>

<body>

    <header>
        <h1 id="titol">Llistat d'articles</h1>

        <?php if (isset($_SESSION['user_id'])): ?>
            <!-- Usuari validat -->
            <div class="usuariLogat">
                <span class="links">Hola, <?= htmlspecialchars((string) ($_SESSION['user_nickname'] ?? '')) ?></span>

                <form action="<?= BASE_URL ?>/controladors/logoutController.php" method="POST">
                    <button type="submit" class="btnLogin">Tancar sessió</button>
                </form>
            </div>
        <?php else: ?>
            <!-- Usuari anònim -->
            <div class="usuariLogat">
                <a class="btnLogin" href="<?= BASE_URL ?>/vistes/user/login.php">Login</a>
                <a class="btnLogin" href="<?= BASE_URL ?>/vistes/user/register.php">Registre</a>
            </div>
        <?php endif; ?>
    </header>

    <?php if ($avisSessio !== ''): ?>
        <p class="links"><?= htmlspecialchars($avisSessio) ?></p>
    <?php endif; ?>

    <!-- Selector de la quantitat d'articles -->
    <form action="<?= BASE_URL ?>/index.php" method="GET">

        <input type="hidden" name="accio" value="guardarLimit">

        <label for="quantitat">Articles per pàgina:</label>

        <select name="quantitat" id="quantitat">

            <option value="all"
                <?= $preferenciaArticles === 'all' ? 'selected' : '' ?>>
                Tots
            </option>

            <option value="5"
                <?= $preferenciaArticles === '5' ? 'selected' : '' ?>>
                5
            </option>

            <option value="10"
                <?= $preferenciaArticles === '10' ? 'selected' : '' ?>>
                10
            </option>

            <option value="15"
                <?= $preferenciaArticles === '15' ? 'selected' : '' ?>>
                15
            </option>

        </select>

        <button type="submit">Guardar preferència</button>

    </form>

    <p>
        <a class="links" href="<?= BASE_URL ?>/index.php?accio=formulari">
            Gestionar articles
        </a>
    </p>

    <!-- Comprovar si hi ha articles -->
    <?php if (empty($articles)): ?>

        <p>No hi ha cap article registrat.</p>

    <?php else: ?>

        <!-- Mostrar els articles -->
        <div class="contenidor-articles">

            <?php foreach ($articles as $article): ?>

                <div class="targeta-article">

                    <h2><?= htmlspecialchars($article['titol']) ?></h2>

                    <p class="article-id">
                        ID: <?= htmlspecialchars((string) $article['id']) ?> <br>
                        Autor: <?= htmlspecialchars((string) $article['nickname']) ?>
                    </p>

                    <p class="article-cos">
                        <?= htmlspecialchars($article['cos']) ?>
                    </p>

                </div>

            <?php endforeach; ?>

        </div>

        <!-- Controls de paginació -->
        <?php if ($mostrarPaginacio): ?>

            <div class="paginacio">

                <?php if ($paginaActual > 1): ?>

                    <a href="<?= BASE_URL ?>/index.php?pagina=<?= $paginaActual - 1 ?>">
                        Anterior
                    </a>

                <?php endif; ?>

                <span class="links">
                    Pàgina <?= $paginaActual ?> de <?= $totalPagines ?>
                </span>

                <?php if ($paginaActual < $totalPagines): ?>

                    <a href="<?= BASE_URL ?>/index.php?pagina=<?= $paginaActual + 1 ?>">
                        Següent
                    </a>

                <?php endif; ?>

            </div>

        <?php endif; ?>

    <?php endif; ?>

</body>

</html>
