<?php

declare(strict_types=1);

use Entity\Collection\GenreCollection;
use Entity\Collection\GameCollection;
use Entity\Genre;
use Html\AppWebPage;

require_once '../vendor/autoload.php';

if (!isset($_GET['id']) || !ctype_digit($_GET['id'])) {
    echo "Paramètre 'id' manquant ou invalide.";
    exit;
}

$genreId = (int) $_GET['id'];

try {
    $genre = Genre::findById($genreId);
} catch (Entity\Exception\EntityNotFoundException $e) {
    echo "Genre non trouvé pour l'ID : $genreId";
    exit;
}

$page = new AppWebPage();
$genreName = $page->escapeString($genre->getDescription());
$page->setTitle('Jeux vidéo : ' . $genreName);
$page->appendCssUrl('/css/listGenre-Categorie.css');

$page->appendContent('<div class="section">');
$page->appendContent('<div class="list">');

// Gestion du tri
$sort = $_GET['sort'] ?? 'title';
$validSorts = ['title', 'year'];
if (!in_array($sort, $validSorts)) {
    $sort = 'title';
}

// Récupération et tri
$games = GenreCollection::findByGenreId($genreId);

usort($games, function ($a, $b) use ($sort) {
    if ($sort === 'title') {
        return strcmp($a['name'], $b['name']);
    } else {
        return $a['releaseYear'] <=> $b['releaseYear'];
    }
});

// Formulaire de tri
$titleChecked = ($sort === 'title') ? 'checked' : '';
$yearChecked = ($sort === 'year') ? 'checked' : '';

$page->appendContent('<div class="section">');
$page->appendContent('
    <form method="GET" class="sort-form">
        <input type="hidden" name="id" value="' . $genreId . '"/>
        <label><input type="radio" name="sort" value="title" ' . $titleChecked . '> Trier par titre</label>
        <label><input type="radio" name="sort" value="year" ' . $yearChecked . '> Trier par année</label>
        <button type="submit">Trier</button>
    </form>
');

// Affichage des jeux triés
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
