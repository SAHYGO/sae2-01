<?php

declare(strict_types=1);

use Entity\Collection\GenreCollection;
use Html\AppWebPage;

require_once '../vendor/autoload.php';

$genreId =(int) $_GET['id'];
$category =

$page = new AppWebPage('Jeux vidéo : ');

$page->appendCssUrl('/css/index.css');

$page->appendContent('<div class="section">');
$page->appendContent('<div class="list">');

foreach (GenreCollection::findByGenreId($genreId) as $game) {
    $id = $game['id'];
    $name = $page->escapeString($game['name']);
    $year = $game['releaseYear'];
    $description = $game['shortDescription'];

    $page->appendContent(
        "<a class='item-link' href='listGame.php?gameId={$id}'>{$name} ({$year}) {$description}</a>"
    );
}

$page->appendContent('</div></div>');

echo $page->toHTML();
