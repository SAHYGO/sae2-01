<?php

declare(strict_types=1);

use Entity\Collection\GenreCollection;
use Html\AppWebPage;

require_once '../vendor/autoload.php';

$page = new AppWebPage('Liste des genres');


$page->appendCssUrl('/css/index.css');

$page->appendContent('<div class="section">');
$page->appendContent('<h2 class="section-title">Genres</h2>');
$page->appendContent('<div class="list">');

foreach (GenreCollection::findAll() as $genre) {
    $id = $genre->getId();
    $description = $page->escapeString($genre->getDescription());

    $page->appendContent(
        "<a class='item-link' href='listGame.php?genreId={$id}'>{$description}</a>"
    );
}

$page->appendContent('</div></div>');

echo $page->toHTML();
