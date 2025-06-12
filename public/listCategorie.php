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
$genreName = $page->escapeString($category->getDescription());
$page->setTitle('Jeux vidéo : '.$genreName);

$page->appendCssUrl('/css/listGenre-Categorie.css');


$page->appendContent('<div class="section">');
$page->appendContent('<h2 class="section-title">Catégories</h2>');
$page->appendContent('<div class="list">');

foreach (CategoryCollection::findByCategoryId($categoryId) as $game) {
    $id = $game['id'];
    $posterId = $game['posterId'];
    $name = $page->escapeString($game['name']);
    $year = $game['releaseYear'];
    $description = $game['shortDescription'];

    $page->appendContent(
        "<a class='item-link' href='listGame.php?gameId={$id}'>
                    <div> <img class='poster' src='poster.php?posterId={$posterId}' alt='Poster de la série {$page->escapeString($game['name'])}'/> </div>
                    <div class='description'><h4>{$name} ({$year})</h4>  
                    <p>{$description}</p></div>
                 </a>"
    );
}

$page->appendContent('</div></div>');

echo $page->toHTML();
