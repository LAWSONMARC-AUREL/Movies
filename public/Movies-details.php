<?php

declare(strict_types=1);


use Entity\Collection\ActorMoviesCollection;
use Entity\Exception\EntityNotFoundException;
use Entity\Movie;
use Exception\ParameterException;
use Html\AppWebPage;

try {
    $appWebPage=new AppWebPage();
    if (!(isset($_GET['movieId' ])) || !ctype_digit($_GET['movieId' ])) {
        throw new ParameterException("Paramètre incorrect");
    }
    $movieId=(int)$_GET['movieId' ];
    $movie=Movie::findById($movieId);
    $appWebPage->setTitle("Films - {$movie->getTitle()}");
    //$poster=Image::findById($movie->getPosterId());
    $appWebPage->appendContent(<<<HTML
<div class="content">
    <div class="presentation">
        <div class="poster">
            <img src="" alt="test">
        </div>
        <div class="information">
            <div class="Title">{$movie->getTitle()}</div>
            <div class="date">{$movie->getReleaseDate()}</div>
            <div class="Original">{$movie->getOriginalTitle()}</div>
            <div class="Slogan">{$movie->getTagline()}</div>
            <div class="Resume">{$movie->getOverview()}</div>
            
        </div>
    </div>

HTML);
    $actors=ActorMoviesCollection::findAll($movieId);
    $appWebPage->appendContent("<div class='Actors'>");
    foreach ($actors as $line) {
        $appWebPage->appendContent(<<<HTML
        
        <div class="Name" >{$line->getName()}</div>
        </div></div>
        <div class="footer">{$appWebPage->getLastModification()}</div>
HTML);
        // <div class="Image" >{Image::findById($line->getAvatarId()}</div>
        //        <div class="role" > {$line->getRole($movieId)}</div>
    }
    echo $appWebPage->toHTML();
} catch (ParameterException) {
    http_response_code(400);
}/* catch (EntityNotFoundException) {
    http_response_code(404);
} catch (Exception) {
    http_response_code(500);
} */
