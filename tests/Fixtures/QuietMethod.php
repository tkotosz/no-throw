<?php

declare(strict_types=1);

namespace Tkotosz\NoThrow\Tests\Fixtures;

use Tkotosz\NoThrow\NoThrow;

final class QuietMethod
{
    #[NoThrow]
    public function __invoke(): int
    {
        return 1;
    }
}
