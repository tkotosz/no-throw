<?php

declare(strict_types=1);

namespace Tkotosz\NoThrow\Tests\Fixtures;

use Tkotosz\NoThrow\NoThrow;

final class OnAProperty
{
    /** @phpstan-ignore attribute.target (the mistake checked here) */
    #[NoThrow]
    public int $value = 1;
}
