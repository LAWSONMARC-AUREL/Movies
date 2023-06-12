<?php

declare(strict_types=1);

namespace Entity;

use Database\MyPdo;
use Entity\Exception\EntityNotFoundException;
use PDO;

class Movie
{
    private int|null $id;
    private string $title;
    private string $tagline;
    private string $runtime;
    private string $realeaseDate;
    private string $overview;
    private string $original;
    private string $originalTitle;
    private string $originalLanguage;
    private int $posterId;

    /**
     * @return int|null
     */
    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * @return string
     */
    public function getTitle(): string
    {
        return $this->title;
    }

    /**
     * @return string
     */
    public function getTagline(): string
    {
        return $this->tagline;
    }

    /**
     * @return string
     */
    public function getRuntime(): string
    {
        return $this->runtime;
    }

    /**
     * @return string
     */
    public function getRealeaseDate(): string
    {
        return $this->realeaseDate;
    }

    /**
     * @return string
     */
    public function getOverview(): string
    {
        return $this->overview;
    }

    /**
     * @return string
     */
    public function getOriginal(): string
    {
        return $this->original;
    }

    /**
     * @return string
     */
    public function getOriginalTitle(): string
    {
        return $this->originalTitle;
    }

    /**
     * @return string
     */
    public function getOriginalLanguage(): string
    {
        return $this->originalLanguage;
    }

    /**
     * @return int
     */
    public function getPosterId(): int
    {
        return $this->posterId;
    }

    /**
     * Renvoie un film précis à l'aide de son id ou EntityNotFoundException
     * @param int $id
     * @return Movie
     */
    public static function findById(int $id): Movie //throws EntityNotFoundException
    {
        $request = MyPDO::getInstance()->prepare(
            <<<'SQL'
    SELECT  *
    FROM movie
    WHERE id = :idMovie
SQL
        );
        $request->bindValue(':idMovie', $id);
        $request->setFetchMode(PDO::FETCH_CLASS, Movie::class);
        $request->execute();
        if (!($ligne = $request->fetch())) {
            throw new EntityNotFoundException("id du film invalide");
        }
        return $ligne;
    }



}
