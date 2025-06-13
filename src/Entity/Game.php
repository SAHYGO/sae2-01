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
    protected ?int $price;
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

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function setName(string $name): void
    {
        $this->name = $name;
    }

    public function setReleaseYear(int $releaseYear): void
    {
        $this->releaseYear = $releaseYear;
    }

    public function setShortDescription(string $shortDescription): void
    {
        $this->shortDescription = $shortDescription;
    }

    public function setPrice(int $price): void
    {
        $this->price = $price;
    }

    public function setWindows(int $windows): void
    {
        $this->windows = $windows;
    }

    public function setLinux(int $linux): void
    {
        $this->linux = $linux;
    }

    public function setMetacritic(?int $metacritic): void
    {
        $this->metacritic = $metacritic;
    }

    public function setMac(int $mac): void
    {
        $this->mac = $mac;
    }

    public function setDeveloperId(?int $developerId): void
    {
        $this->developerId = $developerId;
    }

    public function setPosterId(int $posterId): void
    {
        $this->posterId = $posterId;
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

    public function delete(): Game
    {
        $deleteGame = MyPdo::getInstance()->prepare(
            <<<SQL
DELETE FROM game
WHERE id = :game
SQL
        );
        $deleteGame->execute([':tvShowId' => $this->getId()]);
        $this->setId((int)null);
        return $this;
    }

    public function update(): Game
    {
        $saveGame = MyPdo::getInstance()->prepare(
            <<<SQL
UPDATE game
SET id = :id,
    name = :name,
    releaseYear = :releaseYear,
    shortDescription = :shortDescription,
    price = :price,
    windows = :windows,
    linux = :linux,
    mac = :mac,
    metacritic = :metacritic,
    developerId = :developerId,
    posterId = :posterId
WHERE id = :id
SQL
        );
        $saveGame->execute([':id' => $this->getId(), ':name' => $this->getName(), ':releaseYear' => $this->getReleaseYear(),
            ':shortDescription' => $this->getShortDescription(), ':price' => $this->getPrice(), ':windows' => $this->getWindows(),
            ':linux' => $this->getLinux(), ':mac' => $this->getMac(),':metacritic' => $this->getMetacritic(),
            ':developerId' => $this->getDeveloperId(), ':posterId' => $this->getPosterId()]);
        return $this;
    }

    public static function create(string $name, string $releaseYear, string $shortDescription, string $price, int $windows, int $linux, int $mac, int $developerId ,int $posterId, ?int $id): Game
    {
        $game = new Game();
        $game->setName($name);
        $game->setReleaseYear($releaseYear);
        $game->setShortDescription($shortDescription);
        $game->setPrice($price);
        $game->setWindows($windows);
        $game->setLinux($linux);
        $game->setMac($mac);
        $game->setDeveloperId($developerId);
        $game->setPosterId($posterId);
        if (isset($id)) {
            $game->setId($id);
        }
        return $game;
    }

    protected function insert(): Game
    {
        $insertGame = MyPdo::getInstance()->prepare(
            <<<SQL
        INSERT INTO game
        VALUES (:id,:name,:releaseYear,:shortDescription,:price, :windows, :linux, :mac, :metacritic, :developerId, :posterId)
        SQL
        );
        $insertGame->execute([':id' => $this->getId(), ':name' => $this->getName(), ':releaseYear' => $this->getReleaseYear(),
            ':shortDescription' => $this->getShortDescription(), ':price' => $this->getPrice(), ':windows' => $this->getWindows(),
            ':linux' => $this->getLinux(), ':mac' => $this->getMac(),':metacritic' => $this->getMetacritic(),
            ':developerId' => $this->getDeveloperId(), ':posterId' => $this->getPosterId()]);
        $this->setId(intval((MyPdo::getInstance()->lastInsertId())));
        return $this;
    }

    public function save(): Game
    {
        if ($this->getId() === null) {
            $this->insert();
        } else {
            $this->update();
        }

        return $this;
    }

}