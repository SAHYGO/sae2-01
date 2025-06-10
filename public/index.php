<?php

declare(strict_types=1);

use Database\MyPdo;
use Entity\Genre;
use Entity\Category;
use Html\AppWebPage;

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

function findAllCategories(): array
{
    $stmt = MyPdo::getInstance()->prepare(
        <<<'SQL'
        SELECT id, description
        FROM category
        ORDER BY id
        SQL
    );
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_CLASS, Category::class);
}

$webPage = new AppWebPage();
$webPage->appendCssUrl('/css/index.css');
$webPage->appendContent('<h1 class="main-title">Jeux Vidéo</h1>');

$webPage->appendContent('<div class="section"><h2 class="section-title">Genres</h2><div class="list">');
foreach (findAllGenres() as $genre) {
    $id = $genre->getId();
    $description = $webPage->escapeString($genre->getDescription());
    $webPage->appendContent("<a class='item-link' href='ListeJeux.php?type=genre&id={$id}'>{$description}</a>");
}
$webPage->appendContent('</div></div>');

$webPage->appendContent('<div class="section"><h2 class="section-title">Catégories</h2><div class="list">');
foreach (findAllCategories() as $category) {
    $id = $category->getId();
    $description = $webPage->escapeString($category->getDescription());
    $webPage->appendContent("<a class='item-link' href='ListeJeux.php?type=category&id={$id}'>{$description}</a>");
}
$webPage->appendContent('</div></div>');

echo $webPage->toHTML();
