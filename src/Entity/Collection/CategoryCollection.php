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
}