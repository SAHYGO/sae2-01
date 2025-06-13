<?php

namespace Entity;

use Database\MyPdo;
use Entity\Exception\EntityNotFoundException;
use PDO;

class Game
{
    private int $id;
    private string $name;
    protected int $releaseYear;
    private string $shortDescription;
    protected int $price;
    protected int $windows;
    protected int $linux;
    protected int $mac;
    protected ?int $metacritic;
    protected ?int $developerId;
    protected int $posterId;

    public function getId(): int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getReleaseYear(): int
    {
        return $this->releaseYear;
    }

    public function getShortDescription(): string
    {
        return $this->shortDescription;
    }

    public function getPrice(): int
    {
        return $this->price;
    }

    public function getWindows(): int
    {
        return $this->windows;
    }

    public function getMac(): int
    {
        return $this->mac;
    }

    public function getLinux(): int
    {
        return $this->linux;
    }

    public function getMetacritic(): int | null
    {
        return $this->metacritic;
    }

    public function getDeveloperId(): int | null
    {
        return $this->developerId;
    }

    public function getPosterId(): int
    {
        return $this->posterId;
    }

    public static function findById(int $gameId): Game
    {
        $stmtGame = MyPDO::getInstance()->prepare(
            <<<'SQL'
            SELECT id, 
                   name, 
                   releaseYear, 
                   shortDescription, 
                   price, 
                   windows, 
                   linux, 
                   mac, 
                   metacritic, 
                   developerId,
                   posterId
            FROM game
            WHERE id = ?
            SQL
        );

        $stmtGame->bindParam(1, $gameId);
        $stmtGame->execute();

        if (($game = $stmtGame->fetchObject(Game::class)) === false) {
            throw new Exception\EntityNotFoundException();
        }
        return $game;
    }

    public function getAllCategory(): array
    {
        $stmt = MyPdo::getInstance()->prepare(
            <<<SQL
            SELECT id, description
            FROM category
            JOIN game_category ON category.id = game_category.categoryId
            WHERE game_category.gameId = :id
        SQL
        );

        $stmt->execute(['id' => $this->getId()]);
        $stmt->setFetchMode(PDO::FETCH_CLASS, Category::class);
        $category = $stmt->fetchAll();

        if (!$category) {
            throw new EntityNotFoundException("La catégorie avec l’ID : " . $this->getId() . "est introuvable");
        }

        return $category;
    }

    public function getAllGenres(): array
    {
        $stmt = MyPdo::getInstance()->prepare(
            <<<SQL
            SELECT id, description
            FROM genre
            JOIN game_genre ON genre.id = game_genre.genreId
            WHERE game_genre.gameId = :id
        SQL
        );

        $stmt->execute(['id' => $this->getId()]);
        $stmt->setFetchMode(PDO::FETCH_CLASS, Genre::class);
        $genre = $stmt->fetchAll();

        if (!$genre) {
            throw new EntityNotFoundException("Le genre avec l'ID : " . $this->getId() . "est introuvable");
        }
        return $genre;
    }
}