<?php

class Article
{
    private PDO $connexio;

    public function __construct(PDO $connexio)
    {
        $this->connexio = $connexio;
    }

    public function insertar(string $titol, string $cos, int $idUser): int
    {
        $sql = "INSERT INTO articles (titol, cos, id_user)
                VALUES (:titol, :cos, :id_user)";

        $stmt = $this->connexio->prepare($sql);
        $stmt->execute([
            ':titol'   => $titol,
            ':cos'     => $cos,
            ':id_user' => $idUser
        ]);

        return (int) $this->connexio->lastInsertId();
    }

    public function eliminar(int $id, int $idUser): bool
    {
        $sql = "DELETE FROM articles WHERE id = :id AND id_user = :id_user";

        $stmt = $this->connexio->prepare($sql);
        $stmt->execute([':id' => $id, ':id_user' => $idUser]);

        return $stmt->rowCount() > 0;
    }

    public function modificar(int $id, string $titol, string $cos, int $idUser): bool
    {
        $sql = "UPDATE articles SET titol = :titol, cos = :cos
                WHERE id = :id AND id_user = :id_user";

        $stmt = $this->connexio->prepare($sql);

        return $stmt->execute([
            ':id'      => $id,
            ':titol'   => $titol,
            ':cos'     => $cos,
            ':id_user' => $idUser
        ]);
    }

    // Només retorna l'article si és de l'usuari
    public function buscarPerId(int $id, int $idUser): array|false
    {
        $sql = "SELECT * FROM articles WHERE id = :id AND id_user = :id_user";

        $stmt = $this->connexio->prepare($sql);
        $stmt->execute([':id' => $id, ':id_user' => $idUser]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // $idUser null = anònim (tots); amb valor = només els seus
    public function obtenirTots(?int $idUser = null): array
    {
        $sql = "SELECT a.*, u.nickname
                FROM articles a
                JOIN users u ON u.id = a.id_user";

        if ($idUser === null) {
            $stmt = $this->connexio->query($sql . " ORDER BY a.id");
        } else {
            $stmt = $this->connexio->prepare($sql . " WHERE a.id_user = :id_user ORDER BY a.id");
            $stmt->execute([':id_user' => $idUser]);
        }

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenirPaginats(int $limit, int $offset, ?int $idUser = null): array
    {
        $sql = "SELECT a.*, u.nickname
                FROM articles a
                JOIN users u ON u.id = a.id_user"
             . ($idUser === null ? "" : " WHERE a.id_user = :id_user")
             . " ORDER BY a.id LIMIT :limit OFFSET :offset";

        $stmt = $this->connexio->prepare($sql);

        if ($idUser !== null) {
            $stmt->bindValue(':id_user', $idUser, PDO::PARAM_INT);
        }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function comptarTots(?int $idUser = null): int
    {
        if ($idUser === null) {
            $stmt = $this->connexio->query("SELECT COUNT(*) FROM articles");
        } else {
            $stmt = $this->connexio->prepare("SELECT COUNT(*) FROM articles WHERE id_user = :id_user");
            $stmt->execute([':id_user' => $idUser]);
        }

        return (int) $stmt->fetchColumn();
    }
}