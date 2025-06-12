<?php

namespace Entity;

use Database\MyPdo;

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
}