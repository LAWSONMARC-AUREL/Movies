<?php

declare(strict_types=1);

use Database\MyPdo;
use Entity\Exception\EntityNotFoundException;

class ActorMovies
{
    private String $role;
    private String $jpeg;
    private String $name;

    /**
     * Accesseur sur l'attribut role de la classe ActorMovies
     * @return String
     */
    public function getRole(): String
    {
        return $this->role;
    }
    /**
     * Accesseur sur l'attribut jpeg de la classe ActorMovies
     * @return String
     */
    public function getJpeg(): String
    {
        return $this->jpeg;
    }
    /**
     * Accesseur sur l'attribut name de la classe ActorMovies
     * @return String
     */
    public function getName(): String
    {
        return $this->name;
    }

    /**
     *
     * @param int $actorId
     * @param int $movieId
     * @return ActorMovies
     */
    public static function findById(int $actorId, int $movieId): ActorMovies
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
        $request->bindValue(':movieId', $movieId);
        $request->bindValue(':actorId', $actorId);
        $request->setFetchMode(PDO::FETCH_CLASS, ActorMovies::class);
        $request->execute();
        if (($ligne = $request->fetch()) == false) {
            throw new EntityNotFoundException("L'un des identifiants est invalide");
        }
        return $ligne;
    }




}
