<?php

declare(strict_types=1);

namespace Entity\Collection;

use Database\MyPdo;
use Entity\Movie;
use PDO;

class MovieCollection
{
    /** Méthode qui retourne un tableau contenant tous les movies triés par ordre aplhabétique
     * @return Movie[]
     */
    public static function findAll(): array
    {
        $requete=MyPdo::getInstance()->prepare(
            <<<SQL
                SELECT *
                FROM movie
                ORDER BY title;
SQL
        );
        $requete->execute();
        return $requete->fetchAll(PDO::FETCH_CLASS, Movie::class);


    }
}
