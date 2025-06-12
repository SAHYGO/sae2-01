<?php

declare(strict_types=1);

use Entity\Collection\GenreCollection;
use Entity\Genre;
use Html\AppWebPage;

require_once '../vendor/autoload.php';

$genreId = (int) $_GET['id'];
$genre = Genre::findById($genreId);

$page = new AppWebPage();
$genreName = $page->escapeString($genre->getDescription());
$page->setTitle('Jeux vidéo : '.$genreName);

$page->appendCssUrl('/css/listGenre-Categorie.css');

$page->appendContent('<div class="section">');
$page->appendContent('<div class="list">');

foreach (GenreCollection::findByGenreId($genreId) as $game) {
    $id = $game['id'];
    $posterId = $game['posterId'];
    $name = $page->escapeString($game['name']);
    $year = $game['releaseYear'];
    $description = $game['shortDescription'];

    $page->appendContent(
        "<a class='item-link' href='VideoGame.php?gameId={$id}'>
                    <div> <img class='poster' src='poster.php?posterId={$posterId}' alt='Poster de la série {$page->escapeString($game['name'])}'/> </div>
                    <div class='description'><h4>{$name} ({$year})</h4>  
                    <p>{$description}</p></div>
                 </a>"
    );
}

$page->appendContent('</div></div>');

echo $page->toHTML();
