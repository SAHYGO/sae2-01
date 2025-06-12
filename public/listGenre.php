<?php

declare(strict_types=1);

use Entity\Collection\GenreCollection;
use Entity\Genre;
use Html\AppWebPage;

require_once '../vendor/autoload.php';

if (!isset($_GET['id']) || !ctype_digit($_GET['id'])) {
    echo "Paramètre 'id' manquant ou invalide.";
    exit;
}

$genreId = (int) $_GET['id'];

try {
    $genre = Genre::findById($genreId);
} catch (Entity\Exception\EntityNotFoundException $e) {
    echo "Genre non trouvé pour l'ID : $genreId";
    exit;
}

$page = new AppWebPage();
$genreName = $page->escapeString($genre->getDescription());
$page->setTitle('Jeux vidéo : ' . $genreName);

$page->appendCssUrl('/css/listGenre-Categorie.css');

$page->appendContent('<div class="section">');
$page->appendContent('<h2 class="section-title">Jeux du genre : ' . $genreName . '</h2>');
$page->appendContent('<div class="list">');

foreach (GenreCollection::findByGenreId($genreId) as $game) {
    $id = $game['id'];
    $name = $page->escapeString($game['name']);
    $year = $game['releaseYear'];
    $description = $page->escapeString($game['shortDescription']);

    $page->appendContent(
        "<a class='item-link' href='listGame.php?gameId={$id}'>
            <h4>{$name} ({$year})</h4>
            <p>{$description}</p>
        </a>"
    );
}

$page->appendContent('</div></div>');

echo $page->toHTML();
