<?php

declare(strict_types=1);

use Entity\Collection\CategoryCollection;
use Html\AppWebPage;

require_once '../vendor/autoload.php';

$categoryId =(int) $_GET['id'];

$page = new AppWebPage('Liste des catégories');

$page->appendCssUrl('/css/index.css');

$page->appendContent('<div class="section">');
$page->appendContent('<h2 class="section-title">Catégories</h2>');
$page->appendContent('<div class="list">');

foreach (CategoryCollection::findByCategoryId($categoryId) as $game) {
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
