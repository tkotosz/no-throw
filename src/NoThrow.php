<?php

declare(strict_types=1);

namespace Tkotosz\NoThrow;

/**
 * Declares that code throws nothing: on a class (its `__invoke` and every method), a method, a
 * function, a closure or an arrow function. It says what `@throws void` says in PHPDoc, as an
 * attribute: readable at run time (by reflection), and checked by PHPStan with
 * `tkotosz/phpstan-no-throw` (the code must not throw, nor call code that does not say it throws
 * nothing).
 */
#[\Attribute(\Attribute::TARGET_CLASS | \Attribute::TARGET_METHOD | \Attribute::TARGET_FUNCTION)]
final class NoThrow
{
}
