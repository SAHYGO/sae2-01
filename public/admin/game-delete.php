<?php

declare(strict_types=1);

use Entity\Exception\ParameterException;
use Html\Form\gameForm;
use Entity\Game;

try {
    if (!isset($_GET['gameId']) || !ctype_digit($_GET['gameId'])) {
        header("Location: ../index.php", true, 302);
        exit();
    }

    $game = Game::findById($_GET['gameId']);
    $game->delete();
    header("Location: ../index.php", true, 302);
} catch (ParameterException) {
    http_response_code(400);
} catch (Exception) {
    http_response_code(500);
}

