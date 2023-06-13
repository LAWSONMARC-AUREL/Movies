<?php

declare(strict_types=1);

namespace Html\Form;

use Entity\Artist;
use Entity\Movie;
use Exception\ParameterException;
use Html\StringEscaper;

class MoviesForm
{
    use StringEscaper;
    private ?Movie $movie;

    /**
     * @param ?Movie $movie
     */
    public function __construct(?Movie $movie=null)
    {
        $this->movie = $movie;
    }

    /**
     * Accesseur sur l'attribut movie de la classe moviesForm
     * @return Movie|null
     */
    public function getMovie(): ?Movie
    {
        return $this->movie;
    }

      /**
      * Permet de renvoyer le formulaire html permettant de créer un film
      * @param String $action
      * @return String
      */
    public function getHtmlForm(String $action): String
    {

        return (
            <<<HTML
        <form name="formulaire html" method="post" action=$action>
        <label for="title">
        Title 
        <input name="title" type="text"  value="{$this->escapeString($this->getMovie()?->getTitle())}" required >
        </label>
        
        <label for="id">
        <input name="id" type="hidden" value="{$this->getMovie()?->getId()}" required>
        </label>
        
        <label for="originalLanguage">
        OriginalLanguage
        <input name="originalLanguage" type="text" value="{$this->getMovie()?->getOriginalLanguage()}" required>
        </label>
        
        <label for="originalTitle">
        OriginalTitle
        <input name="originalTitle" type="text" value="{$this->getMovie()?->getOriginalTitle()}" required>
        </label>
        
        <label for="overview">
        Overview
        <input name="overview" type="text" value="{$this->getMovie()?->getOverview()}" required>
        </label>
        
        <label for="releaseDate">
        ReleaseDate
        <input name="releaseDate" type="text" value="{$this->getMovie()?->getReleaseDate()}" required>
        </label>
        
        <label for="runtime">
        Runtime
        <input name="runtime" type="text" value="{$this->getMovie()?->getRuntime()}" required>
        </label>
        
        <label for="tagline">
        Tagline
        <input name="tagline" type="text" value="{$this->getMovie()?->getTagline()}" required >
        </label>
        
        <label for="posterId">
        PosterId
        <input name="posterId" type="number" value="{$this->getMovie()?->getPosterId()}" >
        </label>
        
        
        
        <button type="submit">Envoyer</button>  
        </form>
        
        HTML
        );
    }
}
