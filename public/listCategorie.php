<?php

declare(strict_types=1);

use Entity\Category;
use Entity\Collection\CategoryCollection;
use Entity\Collection\GameCollection;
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
$page->appendContent('<div class="list">');

// Gérer le tri
$sort = $_GET['sort'] ?? 'title';
$validSorts = ['title', 'year'];
if (!in_array($sort, $validSorts)) {
    $sort = 'title';
}

// Récupération des jeux associés à la catégorie
$games = CategoryCollection::findByCategoryId($categoryId);

// Tri personnalisé
usort($games, function ($a, $b) use ($sort) {
    if ($sort === 'title') {
        return strcmp($a['name'], $b['name']);
    } else {
        return $a['releaseYear'] <=> $b['releaseYear'];
    }
});

// Boutons radio
$titleChecked = ($sort === 'title') ? 'checked' : '';
$yearChecked = ($sort === 'year') ? 'checked' : '';

// Formulaire de tri
$page->appendContent('<div class="section">');
$page->appendContent('
    <form method="GET" class="sort-form">
        <input type="hidden" name="id" value="'. $categoryId .'"/>
        <label><input type="radio" name="sort" value="title" '. $titleChecked .'> Trier par titre</label>
        <label><input type="radio" name="sort" value="year" '. $yearChecked .'> Trier par année</label>
        <button type="submit">Trier</button>
    </form>
');

// Boucle sur les jeux triés
foreach ($games as $game) {
    $id = $game['id'];
    $posterId = $game['posterId'];
    $name = $page->escapeString($game['name']);
    $year = $game['releaseYear'];
    $description = $game['shortDescription'];

    $page->appendContent("
        <a class='item-link' href='VideoGame.php?gameId={$id}'>
            <div><img class='poster' src='poster.php?posterId={$posterId}' alt='Poster de la série {$name}'/></div>
            <div class='description'><h4>{$name} ({$year})</h4><p>{$description}</p></div>
        </a>
    ");
}

$page->appendContent('</div></div>');

echo $page->toHTML();
