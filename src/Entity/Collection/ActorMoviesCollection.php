<?php

declare(strict_types=1);

namespace Entity\Collection;

use ActorMovies;
use Database\MyPdo;
use PDO;

class ActorMoviesCollection
{
    /**
     * permet de renvoyer un tableau des artistes triés par ordre alphabétique
     * @return ActorMovies[]
     */
    public static function findAll(int $movieId): array
    {
        $request = MyPDO::getInstance()->prepare(
            <<<'SQL'
             SELECT  *
             FROM people p, cast c
             WHERE p.id=c.peopleId
                AND c.movieId= :$movieId
SQL
        );
        $request->bindValue(':movieId', $movieId);
        $request->setFetchMode(PDO::FETCH_CLASS, ActorMovies::class);
        $request->execute();
        return $request->fetchAll();

    }
}
