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
$webPage->appendCssUrl('/css/VideoGame.css');

$game = Game::findById($gameId);
$id = $game->getId();
$posterId = $game->getPosterId();
$title = $game->getName();
$price = $game->getPrice() / 100;


$webPage->setTitle('Jeu Vidéo - ' . $title);

/* === Modifier === */
$webPage->appendContent("
<a href='admin/game-form.php?gameId={$id}' class='icon-link' title='Modifier'>
    <button>
        <svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 512 512'>
            <path d='M362.7 19.3L314.3 67.7 444.3 197.7l48.4-48.4c25-25 25-65.5 0-90.5L453.3 19.3c-25-25-65.5-25-90.5 0zm-71 71L58.6 323.5c-10.4 10.4-18 23.3-22.2 37.4L1 481.2C-1.5 489.7 .8 498.8 7 505s15.3 8.5 23.7 6.1l120.3-35.4c14.1-4.2 27-11.8 37.4-22.2L421.7 220.3 291.7 90.3z'/>
        </svg>
    </button>
</a>");

/* === Supprimer === */
$webPage->appendContent("
<a href='admin/game-delete.php?gameId={$id}' class='icon-link' title='Supprimer' onclick='return confirm(\"Confirmer la suppression ?\")'>
    <button>
        <svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 448 512'>
            <path d='M135.2 17.7C140.6 6.8 151.7 0 163.8 0L284.2 0c12.1 0 23.2 6.8 28.6 17.7L320 32l96 0c17.7 0 32 14.3 32 32s-14.3 32-32 32L32 96C14.3 96 0 81.7 0 64S14.3 32 32 32l96 0 7.2-14.3zM32 128l384 0 0 320c0 35.3-28.7 64-64 64L96 512c-35.3 0-64-28.7-64-64l0-320zm96 64c-8.8 0-16 7.2-16 16l0 224c0 8.8 7.2 16 16 16s16-7.2 16-16l0-224c0-8.8-7.2-16-16-16zm96 0c-8.8 0-16 7.2-16 16l0 224c0 8.8 7.2 16 16 16s16-7.2 16-16l0-224c0-8.8-7.2-16-16-16zm96 0c-8.8 0-16 7.2-16 16l0 224c0 8.8 7.2 16 16 16s16-7.2 16-16l0-224c0-8.8-7.2-16-16-16z'/>
        </svg>
    </button>
</a>");

$webPage->appendContent("</div>"); // .header-actions
$webPage->appendContent("</header>");

/* === MAIN GRID CONTAINER === */
$webPage->appendContent("<div class='container'>");
$webPage->appendContent("<div class='descGame'>");
/* === LEFT COLUMN === */
$webPage->appendContent("<div class='left-col'>");
$webPage->appendContent("<img class='poster' src='poster.php?posterId={$posterId}' alt='Poster du jeu {$webPage->escapeString($title)}'/>");

$webPage->appendContent("<div class='icon'>");
if ($game->getMac() === 1) {
    $webPage->appendContent("<img src='icones/apple-brands.svg' alt='logo apple'>");
}
if ($game->getLinux() === 1) {
    $webPage->appendContent("<img src='icones/linux-brands.svg' alt='logo linux'>");
}
if ($game->getWindows() === 1) {
    $webPage->appendContent("<img src='icones/windows-brands.svg' alt='logo windows'>");
}
$webPage->appendContent("</div>");

$webPage->appendContent("<div class='year'><p>{$game->getReleaseYear()}</p></div>");

if($game->getDeveloperId() !== null){
    $developer = Developer::findById($game->getDeveloperId());
    if($developer !== null){
        $dev = $developer->getName();
    }
    else{
        $dev = 'Non renseigné';
    }
}
else{
    $dev = 'Non renseigné';
}

$webPage->appendContent("<div class='developer'><p>Développeur : {$dev}</p></div>");
$webPage->appendContent("</div>"); // end left-col

/* === RIGHT COLUMN === */
$webPage->appendContent("<div class='right-col'>");

$webPage->appendContent("<div class='critic-price'>");
$score = $game->getMetacritic();

if($score !== null){
    $score = "{$score}/100";
}
else{
    $score = "Pas de note";
}
$webPage->appendContent("<div class='critic'><p>{$score}</p></div>");



$webPage->appendContent("<div class='price'><p>{$price}€</p></div>");
$webPage->appendContent("</div>");

$webPage->appendContent("<div class='description'><p>{$game->getShortDescription()}</p></div>");

$webPage->appendContent("</div>"); // end right-col
$webPage->appendContent("</div>"); // end descGame

/* === METADATA SECTION === */
$webPage->appendContent("<div class='meta-section'></div><div class='bas'>");

$webPage->appendContent("<div class='category'><h2>Catégories :</h2><p>");
foreach ($game->getAllCategory() as $category) {
    $webPage->appendContent("<a class='item-link' href='listCategorie.php?type=genre&id={$category->getId()}'>{$category->getDescription()}</a>");
}
$webPage->appendContent("</p></div>");

$webPage->appendContent("<div class='genre'><h2>Genres :</h2><p>");
foreach ($game->getAllGenres() as $genre) {
    $webPage->appendContent("<a class='item-link' href='listGenre.php?type=category&id={$genre->getId()}'>{$genre->getDescription()}</a>");
}
$webPage->appendContent("</p></div>");

$webPage->appendContent("</div>"); // end bas
$webPage->appendContent("</div>"); // end container

echo $webPage->toHTML();

