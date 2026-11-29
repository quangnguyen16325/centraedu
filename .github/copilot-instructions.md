# Copilot Instructions

This is a Laravel-based education platform (LMS) for Vietnamese university/training centers.
Tech stack: PHP 8.1+, Laravel, MySQL, Cloudflare R2, Blade templates, jQuery.

---

## MANDATORY CODE REVIEW CHECKLIST

When reviewing any changed file or Pull Request, you MUST actively scan for and report ALL of the following. Do not skip any item.

### Review output format

- **Only report rule violations.** Do not recommend, suggest improvements, or explain best practices.
- **No praise, no criticism.** Do not say "good job" or "this could be better". Only violations.
- **Be short.** List violations as a numbered list. Each item: file, line, what is wrong.
- **If no violations found**, respond with only: `done`

Example output:
```
1/ `app/Http/Controllers/UserController.php:25` — DB query in Controller, move to Handler.
2/ `app/Services/OrderService.php:42` — garbage comment `// get data`, remove.
3/ `app/Handlers/PaymentHandler.php:18` — missing PHPDoc on public method.
done (3 violations)
```

### ❶ Architecture violations — scan every PHP file in `app/`
- [ ] Controller contains `DB::`, `->where(`, `->find(`, `->save(`, or any Eloquent/query call → **VIOLATION: move to Handler**
- [ ] Controller contains `if/else` business decisions or data transformation → **VIOLATION: move to Handler**
- [ ] Handler or Service instantiates another class with `new ClassName()` → **VIOLATION: use constructor injection**
- [ ] `app()`, `resolve()`, or `App::make()` used anywhere except service providers → **VIOLATION: use constructor injection**
- [ ] A Controller calls a Service or Repository directly (bypassing Handler) → **VIOLATION: must go through Handler**

### ❷ Comments — scan every comment line
- [ ] Comment that just restates what the code does (e.g. `// return the result`, `// get user`, `// check if exists`) → **VIOLATION: remove it**
- [ ] Comment written in Vietnamese (any Vietnamese word) → **VIOLATION: must be English or removed**
- [ ] Commented-out dead code blocks (`// $foo = ...`) left in the file → **VIOLATION: delete dead code**
- [ ] Garbage or placeholder comments (e.g. `// TODO`, `// fix later`, `// test`) with no real value → **VIOLATION: remove or replace with meaningful comment**

### ❸ PHPDoc — scan every public method
- [ ] Public method missing PHPDoc entirely → **VIOLATION: add PHPDoc**
- [ ] PHPDoc `@param` line has a description after the param name (e.g. `@param string $name The user name`) → **VIOLATION: remove the description, keep type and name only**
- [ ] PHPDoc is missing `@return` → **VIOLATION: add @return**
- [ ] PHPDoc has no blank line between `@param` block and `@return` → **VIOLATION: add blank line**
- [ ] PHPDoc description does not end with a period → **VIOLATION: add period**

### ❹ Method ordering — scan every class
- [ ] A `private` or `protected` method appears before any `public` method in the same class → **VIOLATION: reorder — public first, then protected, then private**

### ❺ Formatting — scan every PHP file
- [ ] Multiple assignment lines using extra spaces to align `=` or `=>` → **VIOLATION: remove alignment spaces**
- [ ] Fully qualified class name used inline (e.g. `\Illuminate\Http\Request`) instead of a `use` import → **VIOLATION: add use statement**
- [ ] Multiple blank lines in a row → **VIOLATION: use only one blank line**
- [ ] Trailing whitespace at end of line → **VIOLATION: remove trailing spaces**
- [ ] Consecutive multi-line `if` blocks are written without a blank line between them → **VIOLATION: add one blank line between condition blocks**
- [ ] Multi-line conditional/query blocks are compressed into a dense layout that reduces readability → **VIOLATION: reformat for clear line spacing**

### ❻ Native type declarations — scan every PHP file
- [ ] A method that previously had a native return type is changed to remove it → **VIOLATION: do not remove declared return type**
- [ ] Public/protected/private method has no native return type while the return type is obvious from surrounding code or nearby similar methods → **VIOLATION: add native return type**
- [ ] Existing parameter or return union types are removed or weakened in an edited method → **VIOLATION: preserve native type declaration**

### ❼ Blade / JavaScript review — scan every `.blade.php` and `.js` file
- [ ] `var` is used in JavaScript → **VIOLATION: use `let` or `const`**
- [ ] A variable is declared with `let` but never reassigned → **VIOLATION: use `const`**
- [ ] Inline script contains Vietnamese text in comments or debug messages → **VIOLATION: use English or remove it**
- [ ] Blade view uses fully qualified class names inline → **VIOLATION: avoid inline FQCN**
- [ ] Trailing whitespace at end of line → **VIOLATION: remove trailing spaces**
- [ ] Consecutive multi-line `if` blocks are written without a blank line between them → **VIOLATION: add one blank line between condition blocks**

### ❽ Review scope — scan the diff first
- [ ] Any edited line that removes an existing type declaration, readability separator, or formatting safeguard from the original code → **VIOLATION: do not regress code style**
- [ ] Any changed line that violates the repository style even if the file already had older unrelated violations → **VIOLATION: report the changed-line violation**

---

## Project Architecture (IMPORTANT — Always Enforce)

This project follows a strict layered architecture, NOT the standard Laravel structure.

Allowed dependency flows:
1. `Controller → Handler → Service → Repository`
2. `Controller → Handler → Repository`

Rules:
- Controller only calls Handler. No business logic in Controller.
- Handler can call Service or Repository.
- Service can call Repository.
- Never call Controller from Handler, Service, or Repository.
- Never call another Controller inside a Controller.
- All Handler and Service classes must be defined as separate classes.
- Flag any Controller that contains if/else decisions, DB queries, or data transformation — move to Handler.

Dependency injection must use constructor property promotion:

```php
public function __construct(
    private readonly SomeHandler $handler
) {
}
```

Flag `app()`, `resolve()`, or `new SomeService()` inline instantiation as violations.

---

## Code And Comments

- Do not add unnecessary or garbage comments.
- Only write comments when the logic is truly complex or non-obvious.
- All comments must be written in English.
- Flag comments written in Vietnamese.

---

## PHPDoc Style

Every public method must have PHPDoc in this exact format:

1. First line: short description ending with a period.
2. Blank line, then `@param` tags — type and name only, no descriptions.
3. If throws, blank line then `@throws`.
4. Blank line then `@return`.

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

Flag any PHPDoc that adds descriptions after param names.

---

## Method Ordering

In every PHP class:
1. `public` methods first
2. `protected` methods next
3. `private` methods last

Flag any private/protected method that appears before a public method.

---

## Formatting Rules

Follow the rules in `tools/.php-cs-fixer.dist.php`. Do not suggest `@PSR12` or other rule sets.

- Do not add extra spaces to align `=>` or `=` across multiple lines.
- Always import classes with `use`; never use fully qualified class names inline.
- Keep one blank line between consecutive multi-line `if` blocks or similar conditional blocks.
- Do not remove native return types from edited methods.
- In JavaScript, never use `var`; use `const` by default and `let` only when reassignment is required.

Wrong:
```php
$foo     = 1;       // extra alignment
'key'         => 1; // extra alignment
public function foo(\Illuminate\Http\Request $req) {} // inline FQCN
```

Correct:
```php
$foo = 1;
'key' => 1,

use Illuminate\Http\Request;
public function foo(Request $req) {}
```
