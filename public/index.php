<?php

declare(strict_types=1);

use Database\MyPdo;
use Entity\Collection\CategoryCollection;
use Entity\Collection\GenreCollection;
use Entity\Genre;
use Entity\Category;
use Html\AppWebPage;

$allGenre = GenreCollection::findAll();
$allCategories = CategoryCollection::findAll();

$webPage = new AppWebPage('Jeux vidéo');

$webPage->appendCssUrl('/css/index.css');

$webPage->appendContent('<div class="section"><h2 class="section-title">Genres</h2><div class="list">');
foreach ($allGenre as $genre) {
    $id = $genre->getId();
    $description = $webPage->escapeString($genre->getDescription());
    $webPage->appendContent("<a class='item-link' href='listGenre.php?type=genre id={$id}'>{$description}</a>");
}
$webPage->appendContent('</div></div>');

$webPage->appendContent('<div class="section"><h2 class="section-title">Catégories</h2><div class="list">');
foreach ($allCategories as $category) {
    $id = $category->getId();
    $description = $webPage->escapeString($category->getDescription());
    $webPage->appendContent("<a class='item-link' href='listCategorie.php?type=category id={$id}'>{$description}</a>");
}
$webPage->appendContent('</div></div>');

echo $webPage->toHTML();
