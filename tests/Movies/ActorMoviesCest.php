<?php

namespace Tests\Movies;

use Entity\ActorMovies;
use Tests\MoviesTester;

class ActorMoviesCest
{
    public function findById(MoviesTester $I): void
    {
        $expectedActors = [
            ['id' => 12, 'name'=>'Aventure']
        ];

        $actors = [ActorMovies::findById(12)];
        $I->assertCount(count($expectedActors), $actors);
        $I->assertContainsOnlyInstancesOf(ActorMovies::class, $actors);
        foreach ($actors as $index => $actor) {
            $expectedActor = $expectedActors[$index];
            $I->assertEquals($expectedActor['id'], $actor->getId());
            $I->assertEquals($expectedActor['name'], $actor->getName());
        }
    }

}
