# rector-replace-scalar-conversion-functions-with-casts

A Rector rule that replaces `intval()`, `floatval()`, `doubleval()`, `strval()` and `boolval()` with the casts that do the same.

```php
-$pence = intval($row['pence']);
-$label = strval(value: $pence + 1);
+$pence = (int) $row['pence'];
+$label = (string) ($pence + 1);
```

## Installation

```sh
composer require --dev ianflanagan1/rector-replace-scalar-conversion-functions-with-casts
```

Then add the rule to your `rector.php`:

```php
use IanFlanagan\RectorRules\ReplaceScalarConversionFunctionsWithCasts\ReplaceScalarConversionFunctionsWithCastsRector;

return RectorConfig::configure()
    ->withRules([ReplaceScalarConversionFunctionsWithCastsRector::class]);
```

Requires PHP 8.3+ and Rector 2.8+.

## What it changes

| Call | Cast |
|---|---|
| `intval($x)` | `(int) $x` |
| `floatval($x)`, `doubleval($x)` | `(float) $x` |
| `strval($x)` | `(string) $x` |
| `boolval($x)` | `(bool) $x` |

The argument may be named (`intval(value: $x)`), and the function's name fully qualified, imported under another name or in any case. The cast gets parentheses wherever the code would otherwise mean something else.

## What it leaves alone

- a call with a base, such as `intval($x, 16)`, even base 10.
- an unpacked argument (`intval(...$x)`), a first-class callable (`intval(...)`), a function's name in a string (`array_map('intval', $xs)`) and a call through a variable.
- a call of a function of the same name that a namespace declares.
- a call with a comment beside its argument, which the cast would drop.

## Why not Pint's `modernize_types_casting`

That fixer, which is PHP CS Fixer's, works on a file's tokens. With PHP CS Fixer 3.95.30, in Pint 1.32.3, it turns `intval(value: $x)` into `(int) (value: $x)`, which isn't PHP, so Pint fails on the file. In a namespace it also turns a call of the namespace's own `intval()`, declared in another file, into a cast. Turn it off when you use this rule.

## Development

The tools come from [devbox](https://www.jetify.com/devbox) and the tasks from [Task](https://taskfile.dev):

```sh
devbox run -- task setup   # once after cloning: install the Composer dependencies and turn on the git pre-commit hook
devbox run -- task check   # PHP-CS-Fixer, PHPStan, PHPUnit and Infection, failing on any problem
```

Before each commit the hook runs `task pre-commit`, which formats with PHP-CS-Fixer, then runs PHPStan and PHPUnit; Infection runs only in `task check`. Stage everything first (`git add -A`): the hook refuses a commit that leaves changes unstaged or files untracked.

To run parallel Claude Code sessions, each in its own worktree, start each with `task agent:start` from the repository root. That needs the agent-worktrees repository checked out at `~/projects/go/agent-worktrees`; the other tasks work without it.

The test in `tests/` is built on Rector's `AbstractRectorTestCase` and runs every fixture in `tests/Fixture/`. Each is a `.php.inc` file holding code before the rule, then a `-----` line and the code the rule should produce; a fixture without a `-----` line holds code the rule must leave unchanged. Infection needs a coverage driver such as pcov, and fails unless the tests kill every mutant.

## License

MIT
