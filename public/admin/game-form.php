<?php

declare(strict_types=1);

use Entity\Exception\EntityNotFoundException;
use Entity\Exception\ParameterException;
use Html\Form\GameForm;
use Html\WebPage;
use Entity\Game;

try {
    if (!isset($_GET['gameId']) || !ctype_digit($_GET['gameId'])) {
        $game = new Game();
        $form = new GameForm(null);
        $webPage = new WebPage();
        $webPage->setTitle("Modifier un jeu");
        $webPage->appendContent($form->getHtmlForm("game-save.php"));
        echo $webPage->toHTML();
    }
    $game = Game::findById(intval($_GET['gameId']));
    $form = new GameForm($game);
    $webPage = new WebPage();
    $webPage->setTitle("Modifier un jeu");
    $webPage->appendContent($form->getHtmlForm("game-save.php"));

    echo $webPage->toHTML();

} catch (ParameterException) {
    echo "hey";
} catch (EntityNotFoundException) {
    http_response_code(404);
} catch (Exception) {
    http_response_code(500);
}
