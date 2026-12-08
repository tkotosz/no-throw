# tkotosz/no-throw

`#[NoThrow]`: an attribute declaring that code throws nothing.

```sh
composer require tkotosz/no-throw
```

```php
use Tkotosz\NoThrow\NoThrow;

#[NoThrow]
final class Answer
{
    public function __invoke(User $user): Response
    {
        return new Response(200, $user->name);
    }
}

$describe = #[NoThrow] static fn (User $user): string => $user->name;
```

It goes on a class (its `__invoke` and every method), a method, a function, a closure or an arrow
function. It says what `@throws void` says in PHPDoc, as an attribute, so code can read it at run
time (by reflection), as a library deciding whether a callable it was given may throw does.

## Checked by PHPStan

On its own the attribute is a claim. [`tkotosz/phpstan-no-throw`](../phpstan-no-throw) checks it:
code marked `#[NoThrow]` (or `@throws void`) must not throw, nor call code that does not say it
throws nothing. It knows this attribute without any configuration:

```sh
composer require --dev tkotosz/phpstan-no-throw
```

## Why an attribute

`@throws void` is read by PHPStan only. An attribute is read by PHP too: a library given a callable
can ask whether it declared it throws nothing, and treat it differently (Turnout, for one, does
not turn its exceptions into a `BrokenPipe`). Keeping it in a package of its own lets any library
use it without depending on another library, and lets the PHPStan extension know it by name.

## Development

```sh
composer install
vendor/bin/phpunit                 # where the attribute goes, read by reflection
vendor/bin/phpstan analyse         # level max
```

## License

MIT, see `LICENSE`.
