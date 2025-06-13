<?php

declare(strict_types=1);

namespace Html\Form;

use Entity\Game;
use Html\StringEscaper;
use Entity\Exception\ParameterException;

class gameForm
{
    use StringEscaper;
    private ?Game $game;

    public function __construct(?Game $game)
    {
        $this->game = $game;
    }
    public function getGame(): ?Game
    {
        return $this->game;
    }

    public function setEntityFromQueryString(): void
    {
        if (!empty($_POST['id']) && ctype_digit($_POST['id'])) {
            $id = intval($_POST['id']);
        } else {
            $id = null;
        }

        if (!empty($_POST['name'])) {
            $name = $this->escapeString($this->stripTagsAndTrim($_POST['name']));
        } else {
            throw new ParameterException("Nom vide");
        }

        if (!empty($_POST['releaseYear'])) {
            $releaseYear = $this->escapeString($this->stripTagsAndTrim($_POST['releaseYear']));
        } else {
            throw new ParameterException("Date vide");
        }

        if (!empty($_POST['shortDescription'])) {
            $shortDescription = $this->escapeString($this->stripTagsAndTrim($_POST['shortDescription']));
        } else {
            throw new ParameterException("Description vide");
        }

        if (!empty($_POST['windows'])) {
            $windows = $this->escapeString($this->stripTagsAndTrim($_POST['windows']));
        } else {
            throw new ParameterException("Windows vide");
        }

        if (!empty($_POST['linux'])) {
            $linux = $this->escapeString($this->stripTagsAndTrim($_POST['linux']));
        } else {
            throw new ParameterException("Linux vide");
        }

        if (!empty($_POST['mac'])) {
            $mac = $this->escapeString($this->stripTagsAndTrim($_POST['mac']));
        } else {
            throw new ParameterException("Mac vide");
        }

        if (!empty($_POST['posterId']) && ctype_digit($_POST['posterId'])) {
            $posterId = intval($_POST['posterId']);
        } else {
            $posterId = null;
        }

        $this->game = Game::create($name, $releaseYear, $shortDescription, $windows, $linux, $mac, $posterId, $id);

        return;
    }

    public function getHtmlForm(string $action): string
    {
        return  <<<HTML
        <h1>{$this->tvShow->getName()}</h1>
            <form method="post" action="{$action}">
                <input name="id" type="hidden" value="{$this->tvShow->getId()}">
                
                    <div class="F_name">
                        <label for="nom">Nom: </label>
                        <input name="name" type="text" value="{$this->escapeString($this->tvShow->getName())}" required>
                    </div>
                    
                    <div class="F_originalName">
                        <label for="nom_original">Nom original : </label>
                        <input name="originalName" type="text" value="{$this->escapeString($this->tvShow->getOriginalName())}" required>
                    </div>
                    
                    <div class="F_homepage">
                        <label for="page_accueil">Homepage: </label>
                        <input name="homepage" type="text" value="{$this->escapeString($this->tvShow->getHomepage())}" required>
                    </div>
                    
                    <div class="F_overview">
                        <label for="description">Description: </label>
                        <input name="overview" type="text" value="{$this->escapeString($this->tvShow->getOverview())}" required>
                    </div>
                        <input name="posterId" type="hidden" value="{$this->tvShow->getPosterId()}">
                    </div>
                <button type="submit">Enregistrer</button>
            </form>
HTML;

    }
}
