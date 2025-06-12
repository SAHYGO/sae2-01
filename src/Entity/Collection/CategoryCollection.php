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
    public static function findByCategoryId(int $categoryId): array
    {
        $category = MyPdo::getInstance()->prepare(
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
       g.posterId,
       p.jpeg
FROM game g
JOIN game_category gt ON (gt.gameId = g.id)
JOIN poster p ON (p.id = g.posterId)
WHERE categoryId = :id
ORDER BY g.releaseYear, g.name
SQL
        );
        $category->execute([':id' => $categoryId]);
        return $category->fetchAll();
    }

}