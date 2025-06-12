<?php

declare(strict_types=1);

use Entity\Collection\CategoryCollection;
use Html\AppWebPage;

require_once '../vendor/autoload.php';

$categoryId = $_GET['id'];

$page = new AppWebPage('Liste des catégories');

$page->appendCssUrl('/css/index.css');

$page->appendContent('<div class="section">');
$page->appendContent('<h2 class="section-title">Catégories</h2>');
$page->appendContent('<div class="list">');

foreach (CategoryCollection::findByCategoryId($categoryId) as $category) {
    $id = $category->getId();
    $description = $page->escapeString($category->getDescription());

    $page->appendContent(
        "<a class='item-link' href='listGame.php?categoryId={$id}'>{$description}</a>"
    );
}

$page->appendContent('</div></div>');

echo $page->toHTML();
