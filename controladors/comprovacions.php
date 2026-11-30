<?php
// Funcions de validació de login i registre.
// Les funcions "comprovar…" de registre retornen un text d'error (string) o null si tot està bé.
// Les de login retornen la fila de l'usuari (array) o false.

// Nickname: obligatori, 3-30 caràcters, només lletres/números/._- i que no existeixi a la BD.
function comprovarNicknameRegister(string $nickname, User $user): ?string
{
    if ($nickname === '') {
        return "El nickname és obligatori.";
    }

    $llargada = mb_strlen($nickname); //Agafa el length del string
    if ($llargada < 3 || $llargada > 30) {
        return "El nickname ha de tenir entre 3 i 30 caràcters.";
    }

    // \p{L} = qualsevol lletra (amb accents), \p{N} = qualsevol número. No deixem espais ni "@".
    // Prohibir la "@" és important: així el login pot distingir un email d'un nickname.
    if (!preg_match('/^[\p{L}\p{N}_.-]+$/u', $nickname)) {
        return "El nickname només pot tenir lletres, números, punts, guions i guions baixos.";
    }

    if ($user->buscarPerNickname($nickname)) {
        return "Aquest nickname ja existeix.";
    }

    return null;
}

// Email: obligatori, format correcte i que no existeixi a la BD.
function comprovarEmailRegister(string $email, User $user): ?string
{
    if ($email === '') {
        return "L'email és obligatori.";
    }

    if (strlen($email) > 255 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return "L'email no té un format vàlid. Ex.: usuari@gmail.com";
    }

    if ($user->buscarPerEmail($email)) {
        return "Aquest email ja està registrat.";
    }

    return null;
}

// Contrasenya: fortalesa. No es "neteja" ni es modifica: es guarda tal qual (com a hash)
// i la protecció contra injecció de codi es fa amb consultes preparades (PDO) i htmlspecialchars.
function comprovarContrasenyaRegister(string $password): ?string
{
    if ($password === '') {
        return "La contrasenya és obligatòria.";
    }

    // bcrypt (PASSWORD_DEFAULT) només fa servir els primers 72 bytes
    if (strlen($password) > 72) {
        return "La contrasenya pot tenir com a màxim 72 caràcters.";
    }

    if (
        strlen($password) < 8 ||
        !preg_match('/[A-Z]/', $password) ||
        !preg_match('/[a-z]/', $password) ||
        !preg_match('/[0-9]/', $password) ||
        !preg_match('/[^a-zA-Z0-9]/', $password)
    ) {
        return "La contrasenya ha de tenir mínim 8 caràcters, una majúscula, una minúscula, un número i un caràcter especial.";
    }

    return null;
}

// Repetir contrasenya: han de ser iguals (en text pla, abans de fer el hash).
function comprovarContrasenyaRepetida(string $password, string $password2): ?string
{
    if ($password2 === '') {
        return "Has de repetir la contrasenya.";
    }

    if (!hash_equals($password, $password2)) {
        return "Les contrasenyes no coincideixen.";
    }

    return null;
}

/* ------------------------------------------------------------------ */
/*  LOGIN                                                             */
/* ------------------------------------------------------------------ */

// Busca un compte per email. Retorna la fila o false si no existeix.
function comprovarEmailLogin(string $email, User $user): array|false
{
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return false;
    }

    return $user->buscarPerEmail($email);
}

// Busca un compte per nickname. Retorna la fila o false si no existeix.
function comprovarNicknameLogin(string $nickname, User $user): array|false
{
    return $user->buscarPerNickname($nickname);
}

// Hash de bcrypt ja calculat (d'una contrasenya qualsevol). Només serveix per al cas
// de "compte inexistent": així el login fa exactament UN password_verify tant si el compte
// existeix com si no, i el temps de resposta no delata quins usuaris estan registrats.
const HASH_FALS = '$2y$10$7MuINiN1gLw/RGN6oYGIie3bzFRzixfi4rjIvVT8v99ZTD756p0oi';

// Compara la contrasenya escrita amb el hash de la BD.
function comprovarContrasenyaLogin(string $password, array|false $fila): bool
{
    if ($fila === false) {
        password_verify($password, HASH_FALS);
        return false;
    }

    return password_verify($password, $fila['password']);
}

/* Funcio OPCIONAL, enviar un correu al email introduït per verificar el email abans de crear un user
function enviarComprovacioEmail(){

}
*/
