<?php

declare(strict_types=1);

use Html\AppWebPage;
use Database\MyPdo;
use Entity\Genre;

function findAllGenres(): array
{
    $stmt = MyPdo::getInstance()->prepare(
        <<<'SQL'
        SELECT id, description
        FROM genre
        ORDER BY id
        SQL
    );
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_CLASS, Genre::class);
}


$webPage = new AppWebPage();
$webPage->appendCssUrl('css/index.css');
$webPage->appendContent('<h1 class="main-title">Jeux Vidéo</h1>');
$webPage->appendContent('<div class="section"><h2 class="section-title">Genres</h2><div class="list">');
foreach (findAllGenres() as $genre) {
    $id = $genre->getId();
    $description = $webPage->escapeString($genre->getDescription());
    $webPage->appendContent("<a class='item-link' href='Jeux.php?type=genre&id={$id}'>{$description}</a>");
}
$webPage->appendContent('</div></div>');


echo $webPage->toHTML();


