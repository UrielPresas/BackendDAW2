<?php

class User
{
    private PDO $connexio;

    public function __construct(PDO $connexio)
    {
        $this->connexio = $connexio;
    }

    // Crea un usuari nou. La contrasenya ja ha d'arribar "hashejada". Retorna l'id generat.
    public function insertar(string $nickname, string $email, string $password): int
    {
        $sql = "INSERT INTO users (nickname, email, password)
                VALUES (:nickname, :email, :password)";

        $stmt = $this->connexio->prepare($sql);

        $stmt->execute([
            ':nickname' => $nickname,
            ':email' => $email,
            ':password' => $password
        ]);

        return (int) $this->connexio->lastInsertId();
    }

    public function buscarPerEmail(string $email): array|false
    {
        $stmt = $this->connexio->prepare("SELECT * FROM users WHERE email = :email");
        $stmt->execute([':email' => $email]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function buscarPerNickname(string $nickname): array|false
    {
        $stmt = $this->connexio->prepare("SELECT * FROM users WHERE nickname = :nickname");
        $stmt->execute([':nickname' => $nickname]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
