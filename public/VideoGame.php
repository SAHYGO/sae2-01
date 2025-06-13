<?php

declare(strict_types=1);

use Entity\Collection\CategoryCollection;
use Entity\Collection\GenreCollection;
use Entity\Collection\GameCollection;
use Entity\Game;
use Entity\Developer;
use Html\AppWebPage;

$webPage = new AppWebPage();

$gameId = (int) $_GET['gameId'];


$game = Game::findById($gameId);
$posterId = $game->getPosterId();
$title = $game->getName();

$webPage->setTitle('Jeu Vidéo - ' . $title);

$price = $game->getPrice() / 100;

$webPage->appendContent("<div> <img class='poster' src='poster.php?posterId={$posterId}' alt='Poster de la série {$webPage->escapeString($game->getName())}'/> </div>");
$webPage->appendContent("<div class='critic'><p>{$game->getMetacritic()}</p></div>");
$webPage->appendContent("<div class='price'><p>{$price}€</p></div>");
$webPage->appendContent("<div class='description'><p>{$game->getShortDescription()}</p></div>");
$webPage->appendContent("<div class='icon'>");

if($game->getMac() === 1){
    $webPage->appendContent("<img src='icones/apple-brands.svg' alt='logo apple'>");
}
if($game->getLinux() === 1){
    $webPage->appendContent("<img src='icones/linux-brands.svg' alt='logo linux'>");
}
if($game->getWindows() === 1){
    $webPage->appendContent("<img src='icones/windows-brands.svg' alt='logo windows'>");
}
$webPage->appendContent("</div>");
$webPage->appendContent("<div class='year'><p>{$game->getReleaseYear()}</p></div>");

$developerId = $game->getDeveloperId();
$developer = Developer::findById($developerId);

$webPage->appendContent("<div class='developer'><p>Développeur : {$developer->getName()}</p></div>");

$categories = $game->getAllCategory();

$webPage->appendContent("<div class='category'><h2>Catégories : </h2> <p> ");

foreach($categories as $category){
    $idCat = $category->getId();
    $descriptionCat = $category->getDescription();
    $webPage->appendContent("<a class='item-link' href='listCategorie.php?type=genre&id={$idCat}'>{$descriptionCat}</a>");
}

$webPage->appendContent("</p></div>");

$genres = $game->getAllGenres();

$webPage->appendContent("<div class='genre'><h2>Genres : </h2> <p> ");

foreach($genres as $genre){
    $idGenre = $genre->getId();
    $descriptionGenre = $genre->getDescription();
    $webPage->appendContent("<a class='item-link' href='listGenre.php?type=category&id={$idGenre}'>{$descriptionGenre}</a>");
}

$webPage->appendContent("</p></div>");

echo $webPage->toHTML();