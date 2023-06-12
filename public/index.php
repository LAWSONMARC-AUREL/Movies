<?php

declare(strict_types=1);

use Database\MyPdo;
use Html\AppWebPage;
use Entity\Collection;

$movies=Collection\MovieCollection::findAll();
$webpage =new AppWebPage("Films");

$webpage->appendContent("<div class='content'>");
foreach ($movies as $elt) {

    $webpage->appendContent(<<<HTML
        <div class='movie'>
        <div class='movie_image'>
            <a href='movies-details.php?movieId={$elt->getId()}'>
                <img src='image.php?imageId={$elt->getPosterId()}&gender=movie' alt=''>
                <p>{$webpage->escapeString($elt->getTitle())}</p>

            </a>
        
         
            </div>
HTML);
    $webpage->appendContent("</div>");


}
$webpage->appendContent("</div>");
$webpage->appendCssUrl("css/style1.css");
$webpage->appendContent(<<<HTML
<footer class='footer'>Dernière modification:{$webpage->getLastModification()}</footer>
HTML);
echo $webpage->toHTML();
