<?php

declare(strict_types=1);

use Html\AppWebPage;
use Entity\Game;
use Html\Form\GameForm;
use Entity\Exception\EntityNotFoundException;
use Entity\Exception\ParameterException;

try {
    $webPage = new AppWebPage('Form');
    $game = null;

    if (isset($_GET['gameId'])) {
        if (ctype_digit($_GET['gameId'])) {
            $gameId = (int) $_GET['gameId'];
            $game = Game::findById($gameId);
        } else {
            throw new ParameterException("The parameter isn't valid.");
        }
    }

    $gameForm = new GameForm($game);
    $htmlForm = $gameForm->getHtmlForm('game-save.php');
    $webPage->appendContent($htmlForm);
    echo $webPage->toHTML();
} catch (ParameterException) {
    http_response_code(400);
} catch (EntityNotFoundException) {
    http_response_code(404);
} catch (Exception) {
    http_response_code(500);
}
