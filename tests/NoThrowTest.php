<?php

declare(strict_types=1);

namespace Tkotosz\NoThrow\Tests;

use PHPUnit\Framework\TestCase;
use Tkotosz\NoThrow\NoThrow;

/** Where the attribute goes, read by reflection as code reading it would. */
final class NoThrowTest extends TestCase
{
    public function testItGoesOnAClassAMethodAFunctionAClosureAndAnArrowFunction(): void
    {
        $closure = #[NoThrow] static function (): int {
            return 1;
        };
        $arrow = #[NoThrow] static fn (): int => 1;

        self::assertCount(1, new \ReflectionClass(Quiet::class)->getAttributes(NoThrow::class));
        self::assertCount(1, new \ReflectionMethod(QuietMethod::class, '__invoke')->getAttributes(NoThrow::class));
        self::assertCount(1, new \ReflectionFunction(quiet(...))->getAttributes(NoThrow::class));
        self::assertCount(1, new \ReflectionFunction($closure)->getAttributes(NoThrow::class));
        self::assertCount(1, new \ReflectionFunction($arrow)->getAttributes(NoThrow::class));
        self::assertInstanceOf(NoThrow::class, new \ReflectionClass(Quiet::class)->getAttributes(NoThrow::class)[0]->newInstance());
    }

    public function testItGoesNowhereElse(): void
    {
        $this->expectException(\Error::class);
        $this->expectExceptionMessage('cannot target property');
        new \ReflectionProperty(OnAProperty::class, 'value')->getAttributes(NoThrow::class)[0]->newInstance();
    }
}

#[NoThrow]
final class Quiet
{
}

final class QuietMethod
{
    #[NoThrow]
    public function __invoke(): int
    {
        return 1;
    }
}

final class OnAProperty
{
    /** @phpstan-ignore attribute.target (the mistake checked here) */
    #[NoThrow]
    public int $value = 1;
}

#[NoThrow]
function quiet(): int
{
    return 1;
}
