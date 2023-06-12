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
    public static function findAll(): array
    {
        $request = MyPDO::getInstance()->prepare(
            <<<'SQL'
            SELECT  role,jpeg,name
            FROM cast c, people p, image i
            WHERE c.id=p.id
                AND p.id=i.id
                AND c.movieId= :movieId
                AND p.id = :actorId
SQL
        );
        $request->setFetchMode(PDO::FETCH_CLASS, ActorMovies::class);
        $request->execute();
        return $request->fetchAll();

    }
}
