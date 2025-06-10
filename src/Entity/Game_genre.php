<?php

namespace Entity;

class Game_genre
{
    private int $gameId;
    private int $genreId;

    public function getGenreId(): int
    {
        return $this->genreId;
    }

    public function getGameId(): int
    {
        return $this->gameId;
    }
}