<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/Article.php';

class ArticleController
{
    private Article $article;

    public function __construct(Article $article)
    {
        $this->article = $article;
    }

    // Cada visitant té la seva pròpia cookie de preferència
    private function nomCookiePreferencia(): string
    {
        if (isset($_SESSION['user_id'])) {
            return 'articlesPerPagina_' . (int) $_SESSION['user_id'];
        }
        return 'articlesPerPagina_anonim';
    }

    // Mostrar el llistat d'articles
    public function index(): void
    {
        // Anònim: null (veu tots). Usuari validat: només els seus
        $idUser = isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : null;

        // Obtenir el total d'articles (segons l'usuari)
        $totalArticles = $this->article->comptarTots($idUser);

        // Llegir la preferència guardada a la cookie d'AQUEST visitant
        $preferenciaArticles = $_COOKIE[$this->nomCookiePreferencia()] ?? 'all';

        // La cookie la pot modificar l'usuari: només acceptem valors vàlids
        if (!in_array($preferenciaArticles, ['all', '5', '10', '15'], true)) {
            $preferenciaArticles = 'all';
        }

        if ($preferenciaArticles === 'all') {

            // Si no hi ha cookie, mostrar tots els articles
            $articles = $this->article->obtenirTots($idUser);

            $paginaActual = 1;
            $totalPagines = 1;
            $mostrarPaginacio = false;

        } else {

            // Utilitzar la quantitat guardada a la cookie
            $articlesPerPagina = (int) $preferenciaArticles;

            $paginaActual = isset($_GET['pagina']) &&
                ctype_digit($_GET['pagina'])
                ? max(1, (int) $_GET['pagina'])
                : 1;

            $totalPagines = max(
                1,
                (int) ceil($totalArticles / $articlesPerPagina)
            );

            $paginaActual = min($paginaActual, $totalPagines);

            $offset = ($paginaActual - 1) * $articlesPerPagina;

            $articles = $this->article->obtenirPaginats(
                $articlesPerPagina,
                $offset,
                $idUser
            );

            $mostrarPaginacio = true;
        }

        require __DIR__ . '/../vistes/articles/articles.php';
    }

    // Gestionar les operacions del formulari CRUD
    public function gestionarCRUD(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/index.php');
            exit;
        }

        // Només els usuaris validats poden inserir, modificar, esborrar o consultar
        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . BASE_URL . '/vistes/user/login.php');
            exit;
        }

        // L'id de l'usuari surt SEMPRE de la sessió, mai del formulari
        $idUser = (int) $_SESSION['user_id'];

        $id = trim($_POST['id'] ?? '');
        $titol = trim($_POST['titol'] ?? '');
        $cos = trim($_POST['cos'] ?? '');

        $errors = [];

        // INSERTAR
        if (isset($_POST['btn-enviar'])) {

            if ($titol === '') {
                $errors['titol'] = "El títol és obligatori.";
            }

            if ($cos === '') {
                $errors['cos'] = "El cos és obligatori.";
            }

            if (empty($errors)) {
                $idGenerat = $this->article->insertar($titol, $cos, $idUser);

                $_SESSION['id'] = $idGenerat;
                $_SESSION['titol'] = $titol;
                $_SESSION['cos'] = $cos;
                $_SESSION['missatge'] = "Article inserit correctament.";

                header('Location: ' . BASE_URL . '/vistes/articles/resultat.php');
                exit;
            }
        }

        // ESBORRAR
        elseif (isset($_POST['btn-esborrar'])) {

            if ($id === '' || !ctype_digit($id) || (int) $id < 1) {
                $errors['id'] = "Introdueix un ID vàlid.";
            } else {
                // Només s'esborra si l'article és de l'usuari
                $eliminat = $this->article->eliminar((int) $id, $idUser);

                if ($eliminat) {
                    $_SESSION['id'] = $id;
                    $_SESSION['missatge'] = "Article esborrat correctament.";

                    header('Location: ' . BASE_URL . '/vistes/articles/resultat.php');
                    exit;
                } else {
                    $errors['id'] = "No existeix cap article amb aquest ID.";
                }
            }
        }

        // MODIFICAR
        elseif (isset($_POST['btn-modificar'])) {

            if ($id === '' || !ctype_digit($id) || (int) $id < 1) {
                $errors['id'] = "Introdueix un ID vàlid.";
            }

            if ($titol === '') {
                $errors['titol'] = "El títol és obligatori.";
            }

            if ($cos === '') {
                $errors['cos'] = "El cos és obligatori.";
            }

            if (empty($errors)) {
                // Comprovem que l'article existeix I és de l'usuari
                $existent = $this->article->buscarPerId((int) $id, $idUser);

                if ($existent === false) {
                    $errors['id'] = "No existeix cap article amb aquest ID.";
                } else {
                    $this->article->modificar((int) $id, $titol, $cos, $idUser);

                    $_SESSION['id'] = $id;
                    $_SESSION['titol'] = $titol;
                    $_SESSION['cos'] = $cos;
                    $_SESSION['missatge'] = "Article modificat correctament.";

                    header('Location: ' . BASE_URL . '/vistes/articles/resultat.php');
                    exit;
                }
            }
        }

        // CONSULTAR
        elseif (isset($_POST['btn-consultar'])) {

            if ($id === '' || !ctype_digit($id) || (int) $id < 1) {
                $errors['id'] = "Introdueix un ID vàlid.";
            } else {
                $resultado = $this->article->buscarPerId((int) $id, $idUser);

                if ($resultado === false) {
                    $errors['id'] = "No existeix cap article amb aquest ID.";
                } else {
                    $_SESSION['resultado'] = $resultado;
                    $_SESSION['missatge'] = "Resultat de la consulta";

                    header('Location: ' . BASE_URL . '/vistes/articles/resultat.php');
                    exit;
                }
            }
        }

        // Tornar al formulari si hi ha errors
        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            $_SESSION['id'] = $id;
            $_SESSION['titol'] = $titol;
            $_SESSION['cos'] = $cos;

            header('Location: ' . BASE_URL . '/index.php?accio=formulari');
            exit;
        }

        header('Location: ' . BASE_URL . '/index.php');
        exit;
    }

    public function guardarArticlesPerPagina(): void
    {
        $quantitat = $_GET['quantitat'] ?? 'all';

        // Només permetem les opcions disponibles
        $opcionsPermeses = ['all', '5', '10', '15'];

        if (!in_array($quantitat, $opcionsPermeses, true)) {
            $quantitat = 'all';
        }

        // Guardar la preferència durant 30 dies
        setcookie(
            $this->nomCookiePreferencia(),
            $quantitat,
            time() + (30 * 24 * 60 * 60),
            BASE_URL . '/'
        );

        // Tornar al llistat
        header('Location: ' . BASE_URL . '/index.php');
        exit;
    }

}