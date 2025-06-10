<?php

declare(strict_types=1);

use Html\AppWebPage;

$webPage = new AppWebPage();
$webPage->appendCssUrl('css/index.css');
$webPage->appendContent('<h1 class="main-title">Jeux Vidéo</h1>');

echo $webPage->toHTML();
