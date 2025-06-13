<?php

declare(strict_types=1);

namespace Html\Form;

use Entity\Game;
use Entity\Collection\CategoryCollection;
use Entity\Collection\GenreCollection;
use Entity\Collection\GameCategoryCollection;
use Entity\Collection\GameGenreCollection;
use Html\StringEscaper;
use Entity\Exception\ParameterException;

class GameForm
{
    use StringEscaper;

    private ?Game $game;

    public function __construct(?Game $game = null)
    {
        $this->game = $game;
    }

    public function getGame(): ?Game
    {
        return $this->game;
    }

    public function setEntityFromQueryString(): void
    {
        $id = (!empty($_POST['id']) && ctype_digit($_POST['id'])) ? (int) $_POST['id'] : null;

        $name = $this->validateField('name', "Nom vide");
        $releaseYear = (int) $this->validateField('releaseYear', "Date vide");
        $shortDescription = $this->validateField('shortDescription', "Description vide");

        $windows = isset($_POST['windows']) ? 1 : 0;
        $linux = isset($_POST['linux']) ? 1 : 0;
        $mac = isset($_POST['mac']) ? 1 : 0;

        $posterId = (!empty($_POST['posterId']) && ctype_digit($_POST['posterId'])) ? (int) $_POST['posterId'] : null;

        // Création de l'objet Game
        $this->game = Game::create($name, $releaseYear, $shortDescription, $windows, $linux, $mac, $posterId, $id);

        // On suppose que Game::create crée un nouvel objet sans catégories/genres liés

        // Gestion des catégories sélectionnées
        if (!empty($_POST['categories']) && is_array($_POST['categories'])) {
            foreach ($_POST['categories'] as $catId) {
                if (ctype_digit($catId)) {
                    // Ici on ajoute la catégorie dans une propriété privée temporaire (car Game n'a pas addCategory)
                    // On va stocker dans un attribut temporaire pour traitement ultérieur
                    $this->selectedCategoryIds[] = (int) $catId;
                }
            }
        }

        // Gestion des genres sélectionnés
        if (!empty($_POST['genres']) && is_array($_POST['genres'])) {
            foreach ($_POST['genres'] as $genreId) {
                if (ctype_digit($genreId)) {
                    $this->selectedGenreIds[] = (int) $genreId;
                }
            }
        }
    }

    private array $selectedCategoryIds = [];
    private array $selectedGenreIds = [];

    public function getSelectedCategoryIds(): array
    {
        return $this->selectedCategoryIds;
    }

    public function getSelectedGenreIds(): array
    {
        return $this->selectedGenreIds;
    }

    private function validateField(string $key, string $errorMessage): string
    {
        if (!empty($_POST[$key])) {
            return $this->escapeString($this->stripTagsAndTrim($_POST[$key]));
        }
        throw new ParameterException($errorMessage);
    }

    public function getHtmlForm(string $action): string
    {
        $game = $this->game;

        $name = $this->escapeString($game?->getName() ?? '');
        $releaseYear = $game?->getReleaseYear() ?? '';
        $shortDescription = $this->escapeString($game?->getShortDescription() ?? '');
        $windows = $game?->getWindows() ? 'checked' : '';
        $linux = $game?->getLinux() ? 'checked' : '';
        $mac = $game?->getMac() ? 'checked' : '';
        $posterId = $game?->getPosterId() ?? '';
        $id = $game?->getId() ?? '';

        // Récupérer catégories et genres associés au jeu via collections spécialisées
        $selectedCategoryIds = [];
        $selectedGenreIds = [];

        if ($game !== null && $game->getId() !== null) {
            $selectedCategoryIds = array_map(fn($cat) => $cat->getId(), GameCategoryCollection::findByGameId($game->getId()));
            $selectedGenreIds = array_map(fn($genre) => $genre->getId(), GameGenreCollection::findByGameId($game->getId()));
        }

        // Si des données viennent d'un post invalide (formulaire soumis avec erreurs), utiliser ces IDs en priorité
        if (!empty($this->selectedCategoryIds)) {
            $selectedCategoryIds = $this->selectedCategoryIds;
        }
        if (!empty($this->selectedGenreIds)) {
            $selectedGenreIds = $this->selectedGenreIds;
        }

        // Récupérer toutes les catégories
        $categoriesHtml = '';
        foreach (CategoryCollection::findAll() as $category) {
            $checked = in_array($category->getId(), $selectedCategoryIds) ? 'checked' : '';
            $desc = $this->escapeString($category->getDescription());
            $categoriesHtml .= <<<HTML
                <label><input type="checkbox" name="categories[]" value="{$category->getId()}" {$checked}> {$desc}</label><br>
            HTML;
        }

        // Récupérer tous les genres
        $genresHtml = '';
        foreach (GenreCollection::findAll() as $genre) {
            $checked = in_array($genre->getId(), $selectedGenreIds) ? 'checked' : '';
            $desc = $this->escapeString($genre->getDescription());
            $genresHtml .= <<<HTML
                <label><input type="checkbox" name="genres[]" value="{$genre->getId()}" {$checked}> {$desc}</label><br>
            HTML;
        }

        return <<<HTML
            <form method="post" action="{$action}">
                <input type="hidden" name="id" value="{$id}">
                <input type="hidden" name="posterId" value="{$posterId}">

                <div class="form-group">
                    <label for="name">Nom :</label>
                    <input type="text" id="name" name="name" value="{$name}" required>
                </div>

                <div class="form-group">
                    <label for="releaseYear">Année de publication :</label>
                    <input type="number" id="releaseYear" name="releaseYear" min="1900" max="2100" value="{$releaseYear}" required>
                </div>

                <div class="form-group">
                    <label for="shortDescription">Description :</label>
                    <input type="text" id="shortDescription" name="shortDescription" value="{$shortDescription}" required>
                </div>

                <div class="form-group">
                    <label>Plateformes :</label><br>
                    <label><input type="checkbox" name="windows" {$windows}> Windows</label>
                    <label><input type="checkbox" name="linux" {$linux}> Linux</label>
                    <label><input type="checkbox" name="mac" {$mac}> Mac</label>
                </div>

                <div class="form-group">
                    <label>Catégories :</label><br>
                    {$categoriesHtml}
                </div>

                <div class="form-group">
                    <label>Genres :</label><br>
                    {$genresHtml}
                </div>

                <button type="submit">Enregistrer</button>
            </form>
        HTML;
    }
}
