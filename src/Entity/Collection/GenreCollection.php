<?php

declare(strict_types=1);

namespace Entity\Collection;

use Database\MyPdo;
use Entity\Genre;
use PDO;

class GenreCollection
{
    /** Méthode retournant un tableau contenant tous les genres
     * triés par ordre alphabétique.
     * @return Genre[]
     */
    public static function findAll(): array
    {
        $genre = MyPDO::getInstance()->prepare(
            <<<'SQL'
SELECT id, description
FROM genre
ORDER BY description
SQL
        );

        $genre->execute();

        return $genre->fetchAll(PDO::FETCH_CLASS, Genre::class);
    }

    /** Méthode retournant un tableau contenant tous les jeux video
     * d'un genre triés par ordre alphabétique.
     * @return array
     */
    public static function findByCategoryId(int $categoryId): array
    {
        $game = MyPdo::getInstance()->prepare(
            <<<'SQL'
SELECT categoryId, gameId
FROM game_category
WHERE categoryId = :id
SQL
        );
        $game->execute([':id' => $categoryId]);
        return $game->fetchAll();
    }

    /** Méthode retournant un tableau contenant tous les jeux vidéo
     * d'un genre triés par ordre alphabétique.
     * @return array
     */
    public static function findByGenreId(int $genreId): array
    {
        $genre = MyPdo::getInstance()->prepare(
            <<<'SQL'
SELECT g.id, 
       g.name, 
       g.releaseYear, 
       g.shortDescription, 
       g.price, 
       g.windows, 
       g.linux, 
       g.mac,  
       g.metacritic,
       g.developerId,
       g.posterId
FROM game g
JOIN game_genre gg ON (gg.gameId = g.id)
WHERE genreId = :id
ORDER BY g.releaseYear, g.name
SQL
        );
        $genre->execute([':id' => $genreId]);
        return $genre->fetchAll();
    }
}

