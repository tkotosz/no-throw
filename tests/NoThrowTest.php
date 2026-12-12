<?php

declare(strict_types=1);

namespace Tkotosz\NoThrow\Tests;

use Error;
use PHPUnit\Framework\TestCase;
use ReflectionClass;
use ReflectionFunction;
use ReflectionMethod;
use ReflectionProperty;
use Tkotosz\NoThrow\NoThrow;
use Tkotosz\NoThrow\Tests\Fixtures\OnAProperty;
use Tkotosz\NoThrow\Tests\Fixtures\Quiet;
use Tkotosz\NoThrow\Tests\Fixtures\QuietMethod;

/** Where the attribute goes, read by reflection as code reading it would. */
final class NoThrowTest extends TestCase
{
    public function testItGoesOnAClassAMethodAFunctionAClosureAndAnArrowFunction(): void
    {
        $closure = #[NoThrow] static function (): int {
            return 1;
        };
        $arrow = #[NoThrow] static fn (): int => 1;

        self::assertCount(1, new ReflectionClass(Quiet::class)->getAttributes(NoThrow::class));
        self::assertCount(1, new ReflectionMethod(QuietMethod::class, '__invoke')->getAttributes(NoThrow::class));
        self::assertCount(1, new ReflectionFunction(quiet(...))->getAttributes(NoThrow::class));
        self::assertCount(1, new ReflectionFunction($closure)->getAttributes(NoThrow::class));
        self::assertCount(1, new ReflectionFunction($arrow)->getAttributes(NoThrow::class));
        self::assertEquals(
            new NoThrow(),
            new ReflectionClass(Quiet::class)->getAttributes(NoThrow::class)[0]->newInstance(),
            'the attribute is made',
        );
    }

    public function testItGoesNowhereElse(): void
    {
        $this->expectException(Error::class);
        $this->expectExceptionMessageIsOrContains('cannot target property');
        new ReflectionProperty(OnAProperty::class, 'value')->getAttributes(NoThrow::class)[0]->newInstance();
    }
}

#[NoThrow]
function quiet(): int
{
    return 1;
}
