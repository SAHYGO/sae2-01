<?php

namespace Entity;

class genre
{
    private int $Id;
    private string $description;

    public function getId(): int
    {
        return $this->Id;
    }

    public function getDescription(): string
    {
        return $this->description;
    }
}