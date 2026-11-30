<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/comprovacions.php';

class UserController
{

    private User $user;

    public function __construct(User $user)
    {
        $this->user = $user;
    }

    /* -------------------------------------------------------------- */
    /*  REGISTRE                                                      */
    /* -------------------------------------------------------------- */
    public function gestionarCRUD(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/index.php');
            exit;
        }

        $nickname = trim($_POST['nickname'] ?? '');
        $email = trim(strtolower($_POST['email'] ?? ''));
        $password = $_POST['password'] ?? '';
        $password2 = $_POST['password2'] ?? '';

        $errors = [];

        if (isset($_POST['btn-enviarRegister'])) {

            // Cada comprovació retorna un text d'error o null
            $errorNick = comprovarNicknameRegister($nickname, $this->user);
            if ($errorNick !== null) {
                $errors['nickname'] = $errorNick;
            }

            $errorEmail = comprovarEmailRegister($email, $this->user);
            if ($errorEmail !== null) {
                $errors['email'] = $errorEmail;
            }

            $errorPassword = comprovarContrasenyaRegister($password);
            if ($errorPassword !== null) {
                $errors['password'] = $errorPassword;
            } else {
                // Només té sentit comparar-les si la primera és vàlida
                $errorPassword2 = comprovarContrasenyaRepetida($password, $password2);
                if ($errorPassword2 !== null) {
                    $errors['password2'] = $errorPassword2;
                }
            }

            if (empty($errors)) {
                try {
                    $this->registrarUser($nickname, $email, $password);

                    header('Location: ' . BASE_URL . '/vistes/user/registerCorrecte.php');
                    exit;
                } catch (PDOException $e) {
                    // 23000 = clau duplicada. Passa si algú registra el mateix email/nickname
                    // just entre la comprovació i l'INSERT (la BD té índexs UNIQUE).
                    if ($e->getCode() !== '23000') {
                        throw $e;
                    }

                    // El missatge de MySQL diu "... for key 'nickname'" (o 'users.nickname').
                    // No busquem només la paraula "nickname" perquè el missatge també conté
                    // el valor repetit (p. ex. un email com nickname1@gmail.com).
                    if (preg_match("~for key '(?:\w+\.)?nickname'~", $e->getMessage())) {
                        $errors['nickname'] = "Aquest nickname ja existeix.";
                    } else {
                        $errors['email'] = "Aquest email ja està registrat.";
                    }
                }
            }

            // Hi ha errors: tornem al formulari guardant el que havia escrit (mai la contrasenya).
            // Les claus porten el sufix "_register" per no barrejar-se amb les del login
            // ni amb les del formulari d'articles.
            $_SESSION['errors_register'] = $errors;
            $_SESSION['nickname_register'] = $nickname;
            $_SESSION['email_register'] = $email;

            header('Location: ' . BASE_URL . '/vistes/user/register.php');
            exit;
        }

        header('Location: ' . BASE_URL . '/vistes/user/register.php');
        exit;
    }

    public function registrarUser(string $nickname, string $email, string $password): int
    {
        // Hash de la contrasenya (mai es guarda en text pla)
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        return $this->user->insertar($nickname, $email, $passwordHash);
    }

    /* -------------------------------------------------------------- */
    /*  LOGIN                                                         */
    /* -------------------------------------------------------------- */
    public function gestionarLogin(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/index.php');
            exit;
        }

        // Es pot entrar amb l'email o amb el nickname (el nickname no pot tenir "@")
        $usuari = trim($_POST['usuari'] ?? '');
        $password = $_POST['password'] ?? '';

        $errors = [];

        if (isset($_POST['btn-enviarLogin'])) {

            if ($usuari === '') {
                $errors['usuari'] = "Escriu el teu email o nickname.";
            }

            if ($password === '') {
                $errors['password'] = "La contrasenya és obligatòria.";
            }

            if (empty($errors)) {
                if (str_contains($usuari, '@')) {
                    $fila = comprovarEmailLogin(strtolower($usuari), $this->user);
                } else {
                    $fila = comprovarNicknameLogin($usuari, $this->user);
                }

                // Mateix missatge si falla l'usuari o la contrasenya (no donem pistes)
                if (!comprovarContrasenyaLogin($password, $fila)) {
                    $errors['general'] = "Credencials incorrectes.";
                } else {
                    // Login correcte: nou id de sessió (evita "session fixation") i guardem l'usuari.
                    // Només guardem l'id i el nom, mai el hash de la contrasenya.
                    session_regenerate_id(true);
                    $_SESSION['user_id'] = (int) $fila['id'];
                    $_SESSION['user_nickname'] = $fila['nickname'];

                    header('Location: ' . BASE_URL . '/index.php');
                    exit;
                }
            }

            $_SESSION['errors_login'] = $errors;
            $_SESSION['usuari_login'] = $usuari;
        }

        header('Location: ' . BASE_URL . '/vistes/user/login.php');
        exit;
    }
}
