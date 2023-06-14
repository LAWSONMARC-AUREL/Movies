<?php

declare(strict_types=1);

use Database\MyPdo;
use Entity\Exception\EntityNotFoundException;
use Exception\ParameterException;
use Html\AppWebPage;
use Entity\Collection;


$movies=Collection\MovieCollection::findAll();
$webpage =new AppWebPage("Films");

$genders=Collection\GenderMoviesCollection::findAll();


$webpage->appendContent("<a class='insert' href='admin/movies-form.php'><div class='add'>Add new movie</div></a></div><div class='content'>");

foreach ($movies as $elt) {

    $webpage->appendContent(<<<HTML
        
        <div class='movie'>
        <a href='movies-details.php?movieId={$elt->getId()}'>
        <div class='movie_image'>
                <img src='image.php?imageId={$elt->getPosterId()}&gender=movie' alt=''>
                
            
        <p class='title_movie'>{$webpage->escapeString($elt->getTitle())}</p>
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
