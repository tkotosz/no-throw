<?php

declare(strict_types=1);

namespace Tkotosz\NoThrow;

use Attribute;

/**
 * Declares that code throws nothing: on a function, a method, a closure, an arrow function or an
 * invokable class (there it covers `__invoke`, and only that). It says what `@throws void` says
 * in PHPDoc, as an attribute: readable at run time (by reflection), and checked by PHPStan with
 * `tkotosz/phpstan-no-throw` (the code must not throw, nor call code that does not declare that
 * it throws nothing).
 */
#[Attribute(Attribute::TARGET_CLASS | Attribute::TARGET_METHOD | Attribute::TARGET_FUNCTION)]
final class NoThrow
{
}
