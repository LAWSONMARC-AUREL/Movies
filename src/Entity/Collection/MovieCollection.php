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
    public static function getMovieByactorId(int $PeopleId): array
    {
        $request=MyPdo::getInstance()->prepare(
            <<<SQL
                SELECT p.id,name,role,title
                FROM people p,cast c, movie m
                WHERE p.id=c.peopleId
                AND c.movieID=m.movieId
                and p.id=:PeopleId
                
                order BY 4;
SQL
        );
        $request->execute([":PeopleId"=>$PeopleId]);
        return $request->fetchAll(PDO::FETCH_CLASS, Movie::class);


    }
}
