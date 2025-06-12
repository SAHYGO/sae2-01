<?php

namespace Entity;

use Database\MyPdo;

class Genre
{
    private int $id;
    private string $description;

    public function getId(): int
    {
        return $this->id;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public static function findById(int $genreId): Genre
    {
        $stmtGenre = MyPDO::getInstance()->prepare(
            <<<'SQL'
            SELECT id, description
            FROM genre
            WHERE id = :genreId
            SQL
        );

        $stmtGenre->execute([':genreId' => $genreId]);

        if (($genre = $stmtGenre->fetchObject(Genre::class)) === false) {
            throw new Exception\EntityNotFoundException();
        }
        return $genre;
    }

}