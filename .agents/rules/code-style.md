When you receive a new task, you must follow this order:

# English-only code and comments
- Absolutely NO unnecessary or "garbage" comments in the codebase.
- Only write comments when the logic is truly complex or non-obvious.
- If a comment is required, it MUST be written in **English**.

# PHPDoc style for function/method declarations

When declaring a function or method, write PHPDoc in this simple style:

1. **First line**: Short description of what the function does.
2. **Blank line**, then list **@param** (one per line). Do not add extra description for each param — type and name only.
3. If the function **@throws**: add one blank line after the last `@param`, then `@throws`.
4. **@return**: add one blank line after the last `@param` (or after `@throws` if present), then `@return`.

### Example (no throws)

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

### Example (with throws)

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

### Example (return array with structure)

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

Keep PHPDoc minimal: description + param list + optional throws + return. No per-param explanations in the list.

# Rule: private below public

In PHP classes, keep all `public` methods before any `protected`/`private` methods.
Specifically:

- `public function ...` comes first (in file order).
- Then `protected` methods.
- Then `private` helper methods at the bottom of the class.

This improves readability and helps reviewers scan the public API first.

## Example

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

# php-cs-fixer rules (project standard)

When writing or editing PHP code, follow the rules defined in `tools/.php-cs-fixer.dist.php`. Use **only** the rules below (no @PSR12 or others). Run the fixer before committing:

```bash
php tools/php-cs-fixer.phar fix
# or
./vendor/bin/php-cs-fixer fix
```

## Rules to apply

Source of truth: `tools/.php-cs-fixer.dist.php` (use only the rules above).

## Practical rules when writing code manually

These are enforced by the fixer, but you MUST follow them while writing so no violation is introduced:

### No alignment spacing

Do NOT add extra spaces to align `=>` or `=` across multiple lines. This is forbidden by PSR-12.

```php
// WRONG — do not do this:
$foo     = 1;
$bar     = 2;
$baz     = 3;

'key'         => 1,
'longer_key'  => 2,

// CORRECT:
$foo = 1;
$bar = 2;
$baz = 3;

'key' => 1,
'longer_key' => 2,
```

### Always import classes with `use` — never use FQCN inline

Do NOT write `\Illuminate\Http\UploadedFile` inline in type-hints, PHPDoc, or code.
Always add a `use` statement at the top of the file and use the short class name.

```php
// WRONG:
public function foo(\Illuminate\Http\UploadedFile $file): void {}

/**
 * @param \Illuminate\Http\UploadedFile $file
 */

// CORRECT:
use Illuminate\Http\UploadedFile;

public function foo(UploadedFile $file): void {}

/**
 * @param UploadedFile $file
 */
```
