<?php

declare(strict_types=1);

use Entity\Category;
use Entity\Collection\CategoryCollection;
use Html\AppWebPage;

require_once '../vendor/autoload.php';

if (!isset($_GET['id']) || !ctype_digit($_GET['id'])) {
    echo "Paramètre 'id' manquant ou invalide.";
    exit;
}

$categoryId = (int) $_GET['id'];

try {
    $category = Category::findById($categoryId);
} catch (Entity\Exception\EntityNotFoundException $e) {
    echo "Catégorie non trouvée pour l'ID : $categoryId";
    exit;
}

$page = new AppWebPage();
$categoryName = $page->escapeString($category->getDescription());
$page->setTitle('Jeux vidéo : ' . $categoryName);

$page->appendCssUrl('/css/listGenre-Categorie.css');

$page->appendContent('<div class="section">');
$page->appendContent('<h2 class="section-title">Jeux de la catégorie : ' . $categoryName . '</h2>');
$page->appendContent('<div class="list">');

foreach (CategoryCollection::findByCategoryId($categoryId) as $game) {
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
