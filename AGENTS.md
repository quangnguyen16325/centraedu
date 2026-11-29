# Codex Project Rules

These instructions apply to the whole repository.

## Backend Architecture

Must follow one of these backend dependency flows:

1. `Controller -> Handler -> Service -> Repository`
2. `Controller -> Handler -> Repository`

Rules:

- Controller only calls Handler.
- Handler can call Service or Repository.
- Service can call Repository.
- Never call Controller from Handler, Service, or Repository.
- Never call another Controller inside a Controller.
- No business logic in Controller.
- All Handler and Service classes must be defined as separate classes following this architecture.

Dependency injection must use constructor property promotion:

```php
public function __construct(
    private readonly ChuongTrinhHandler $handler
) {
}
```

## Code And Comments

- Do not add unnecessary or garbage comments.
- Only write comments when the logic is truly complex or non-obvious.
- If a comment is required, it must be written in English.

## PHPDoc Style

When declaring a function or method, write PHPDoc in this simple style:

1. First line: short description of what the function does.
2. Blank line, then list `@param` tags, one per line.
3. Do not add extra descriptions for each param; use only type and name.
4. If the function throws, add one blank line after the last `@param`, then `@throws`.
5. Add one blank line after the last `@param`, or after `@throws` if present, then `@return`.

Example without throws:

```php
/**
 * Call Google acknowledge and consume (skips when already acknowledged/consumed).
 *
 * @param object $purchase
 * @param string $productId
 * @param string $purchaseToken
 *
 * @return void
 */
```

Example with throws:

```php
/**
 * Fetch purchase from Google for the verify step.
 *
 * @param PointOrder $pointOrder
 * @param array $data
 *
 * @throws Exception
 *
 * @return object
 */
```

Example returning an array:

```php
/**
 * Complete order and return response.
 *
 * @param PointOrder $pointOrder
 * @param object $purchase
 * @param array $data
 *
 * @return array
 */
```

Keep PHPDoc minimal: description, param list, optional throws, and return. Do not write per-param explanations in the list.

## Method Ordering

In PHP classes, keep public methods before protected or private methods.

- `public function ...` comes first in file order.
- Then `protected` methods.
- Then `private` helper methods at the bottom of the class.

Example:

```php
class Example
{
    public function handle(Request $request): Response
    {
        // ...
    }

    public function other(): void
    {
        // ...
    }

    private function helperA(): void
    {
        // ...
    }

    private function helperB(): void
    {
        // ...
    }
}
```

## PHP CS Fixer

When writing or editing PHP code, follow the rules defined in `tools/.php-cs-fixer.dist.php`.
Use only the rules from that file; do not add `@PSR12` or other rule sets unless asked.

Run the fixer before committing when practical:

```bash
php tools/php-cs-fixer.phar fix
# or
./vendor/bin/php-cs-fixer fix
```

Source of truth: `tools/.php-cs-fixer.dist.php`.

## Manual Formatting Rules

Do not add extra spaces to align `=>` or `=` across multiple lines.

Wrong:

```php
$foo     = 1;
$bar     = 2;
$baz     = 3;

'key'         => 1,
'longer_key'  => 2,
```

Correct:

```php
$foo = 1;
$bar = 2;
$baz = 3;

'key' => 1,
'longer_key' => 2,
```

Always import classes with `use`; do not use fully qualified class names inline in type hints, PHPDoc, or code.

Wrong:

```php
public function foo(\Illuminate\Http\UploadedFile $file): void {}

/**
 * @param \Illuminate\Http\UploadedFile $file
 */
```

Correct:

```php
use Illuminate\Http\UploadedFile;

public function foo(UploadedFile $file): void {}

/**
 * @param UploadedFile $file
 */
```
