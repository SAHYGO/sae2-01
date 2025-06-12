<?php

namespace Entity;

use Database\MyPdo;

class Category
{
    public int $id;
    public string $description;

    public function getId(): int
    {
        return $this->id;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public static function findById(int $categoryId): Category
    {
        $stmtCategory = MyPDO::getInstance()->prepare(
            <<<'SQL'
            SELECT id, description
            FROM category
            WHERE id = ?
            SQL
        );

        $stmtCategory->bindParam(1, $categoryId);
        $stmtCategory->execute();

        if (($category = $stmtCategory->fetchObject(Category::class)) === false) {
            throw new Exception\EntityNotFoundException();
        }
        return $category;
    }
}