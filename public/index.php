<?php

declare(strict_types=1);

use Database\MyPdo;
use Html\AppWebPage;
use Entity\Collection;

$movies=Collection\MovieCollection::findAll();
$webpage =new AppWebPage("Films");

$webpage->appendContent("<div class='content'>");
foreach ($movies as $elt) {
    $poster="image.php?imageId=".$elt->getPosterId();
    if($elt->getPosterId()== null) {
        $poster="img/movie.png";
    }
    $webpage->appendContent(<<<HTML
        <div class='movie'>
        <div class='movie_image'>
            <a href='movies-details.php?movieId={$elt->getId()}'>
                <img src='$poster' alt=''>
            </a>
        </div>
            <p><a href='movies-details.php?movieId={$elt->getId()}'>{$webpage->escapeString($elt->getTitle())}</a>
            </p>
HTML);
    $webpage->appendContent("</div>");


}
$webpage->appendContent(<<<HTML
<footer class='footer'>Dernière modification:{$webpage->getLastModification()}</footer>
HTML);
echo $webpage->toHTML();
