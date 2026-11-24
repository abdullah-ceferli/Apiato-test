<?php

namespace App\Ship\Tests\Unit\Criteria;

use App\Ship\Criteria\CreatedTodayCriteria;
use App\Ship\Tests\Fakes\TestUserFactory;
use App\Ship\Tests\Fakes\TestUserRepository;
use App\Ship\Tests\ShipTestCase;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(CreatedTodayCriteria::class)]
final class CreatedTodayCriteriaTest extends ShipTestCase
{
    public function testCriteria(): void
    {
        $this->freezeTime();

        $today = now()->startOfDay();
        $todayModels = TestUserFactory::new()->count(5)->create(['created_at' => $today]);
        TestUserFactory::new()->count(2)->create(['created_at' => $today->subSecond()]);
        $tomorrow = TestUserFactory::new()->create(['created_at' => $today->addDay()]);

        $repository = app(TestUserRepository::class);
        $criteria = new CreatedTodayCriteria();
        $repository->pushCriteria($criteria);

        $result = $repository->all();

        $this->assertEqualsCanonicalizing([...$todayModels->modelKeys(), $tomorrow->getKey()], $result->modelKeys());
    }
}
