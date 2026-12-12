# tkotosz/no-throw

[![License](https://poser.pugx.org/tkotosz/no-throw/license)](https://packagist.org/packages/tkotosz/no-throw)
[![Latest Stable Version](https://poser.pugx.org/tkotosz/no-throw/version)](https://packagist.org/packages/tkotosz/no-throw)
[![CI](https://github.com/tkotosz/no-throw/actions/workflows/ci.yml/badge.svg)](https://github.com/tkotosz/no-throw/actions/workflows/ci.yml)

`#[NoThrow]`: an attribute declaring that code throws nothing. It says what `@throws void` says in
PHPDoc, but as an attribute PHP itself can read: a library given a callable can ask, at run time,
whether it declared that it throws nothing.

It has no dependencies.

```sh
composer require tkotosz/no-throw
```

PHP 8.4 or later.

## Usage

The attribute goes on a function, a method, a closure, an arrow function or an invokable class.
On a class it covers the class's `__invoke` method, and only that.

```php
<?php

use Tkotosz\NoThrow\NoThrow;

#[NoThrow]
final class Greet
{
    public function __invoke(string $name): string
    {
        return "Hello, {$name}";
    }
}

$shout = #[NoThrow] static fn (string $text): string => strtoupper($text);
$decode = static fn (string $json): mixed => json_decode($json, flags: JSON_THROW_ON_ERROR);

/** Whether a closure or an invokable object declares that it throws nothing. */
function throwsNothing(object $callable): bool
{
    if ($callable instanceof Closure) {
        return new ReflectionFunction($callable)->getAttributes(NoThrow::class) !== [];
    }
    $class = new ReflectionClass($callable);

    return $class->getAttributes(NoThrow::class) !== []
        || $class->getMethod('__invoke')->getAttributes(NoThrow::class) !== [];
}

var_dump(throwsNothing(new Greet()), throwsNothing($shout), throwsNothing($decode));
// bool(true)
// bool(true)
// bool(false)
```

## Checked by PHPStan

On its own the attribute is a claim. [`tkotosz/phpstan-no-throw`](https://github.com/tkotosz/phpstan-no-throw)
checks it: code marked `#[NoThrow]` (or `@throws void`) must not throw, nor call code that does
not declare that it throws nothing. It knows this attribute without any configuration:

```sh
composer require --dev tkotosz/phpstan-no-throw
```

## Why an attribute

`@throws void` is read by PHPStan only. An attribute is read by PHP too, so a library given a
callable can treat one that throws nothing differently: skip wrapping it in a `try`, or not turn
its exceptions into an error result of its own. Keeping the attribute in a package of its own lets
any library use it without depending on another library, and lets the PHPStan extension know it
by name.

## Development

```sh
composer install
vendor/bin/phpunit                 # where the attribute goes, read by reflection; the README's example
vendor/bin/phpstan analyse         # level max
vendor/bin/phpcs                   # code style (PSR-12, classes imported with use); vendor/bin/phpcbf fixes it
```

## License

MIT, see `LICENSE`.
