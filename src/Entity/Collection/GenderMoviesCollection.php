<?php

declare(strict_types=1);

namespace Entity\Collection;

use Database\MyPdo;
use Entity\Gender;
use PDO;

class GenderMoviesCollection
{
    /**
     * Méthode qui renvoie tous les genres différents
     * @return array
     */
    public static function findAll(): array
    {
        $request = MyPDO::getInstance()->prepare(
            <<<'SQL'
             SELECT  *
             FROM genre
SQL
        );
        $request->execute();
        return $request->fetchAll(PDO::FETCH_CLASS, Gender::class);

    }
}
