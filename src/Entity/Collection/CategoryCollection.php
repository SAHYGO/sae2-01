<?php

namespace Entity\Collection;

use Database\MyPdo;
use Entity\Category;
use PDO;

class CategoryCollection
{
    /** Méthode retournant un tableau contenant toutes les categories
     * triés par ordre alphabétique.
     * @return Category[]
     */
    public static function findAll(): array
    {
        $category = MyPDO::getInstance()->prepare(
            <<<'SQL'
SELECT id, description
FROM category
ORDER BY description
SQL
        );

        $category->execute();

        return $category->fetchAll(PDO::FETCH_CLASS, Category::class);
    }

    /** Méthode retournant un tableau contenant tous les jeux vidéo
     * d'un genre triés par ordre alphabétique.
     * @return array
     */
    public static function findByCategoryId(int $gameId): array
    {
        $game = MyPdo::getInstance()->prepare(
            <<<'SQL'
SELECT gameId, categoryId
FROM Game_category
WHERE gameid = :id
SQL
        );
        $game->execute([':id' => $gameId]);
        return $game->fetchAll();
    }

}