<?php

declare(strict_types=1);

use Database\MyPdo;
use Html\AppWebPage;
use Entity\Collection;

$movies=Collection\MovieCollection::findAll();
$webpage =new AppWebPage("Films");

$webpage->appendContent("<div class='content'>");
foreach ($movies as $elt) {

    $webpage->appendContent("<div class='movie'><div class='movie_image'><img src='image.php?imageId={$elt->getPosterId()}'><a href='movies-details.php?movieId={$elt->getId()}'></a></img>
</div><p><a href='movies-details.php?movieId={$elt->getId()}'>{$webpage->escapeString($elt->getTitle())}</a></p>");
    $webpage->appendContent("</div>");


}
$webpage->appendContent("<footer class='footer'>Dernière modification:{$webpage->getLastModification()}</footer>");
echo $webpage->toHTML();
