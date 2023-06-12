<?php

declare(strict_types=1);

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


}
