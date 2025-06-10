<?php

namespace Entity;

class genre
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
}