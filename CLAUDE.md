# rector-replace-scalar-conversion-functions-with-casts

A Rector rule, published as a Composer package, that replaces `intval()`, `floatval()`, `doubleval()`, `strval()` and `boolval()` with casts.

Rector's printer doesn't add every pair of parentheses a new cast needs around an expression it reuses, so the rule asks for them itself (`bindsAsTightlyAsACast`). Give an expression no parentheses only once a fixture shows the code still means the same without them.

## Checks

The project uses its own tools, not the PHP preset, because it supports PHP 8.3 to 8.5 (the CI matrix) and its fixtures in `tests/Fixture/` break rules on purpose.

The git pre-commit hook, `.githooks/pre-commit`, which `task setup` turns on, runs `task pre-commit`. That task refuses to run while the working tree has unstaged changes or untracked files, so commit with `git add -A && git commit -m "…"`. No Claude Code hook checks this project.

Run each as `devbox run -- task <name>`:

| Task | Runs |
|---|---|
| `fix` | `vendor/bin/php-cs-fixer fix --show-progress none`, with `.php-cs-fixer.php` |
| `fix:check` | `vendor/bin/php-cs-fixer check --show-progress none --diff` |
| `lint` | Nothing: the project has no rules of its own yet |
| `analyze` | `vendor/bin/phpstan analyse --no-progress`, with `phpstan.neon` |
| `test:unit` | `vendor/bin/phpunit` |
| `test:mutation` | `vendor/bin/infection` with CI's flags, with `infection.json5`: fails unless every mutant is killed. pcov, its coverage driver, comes from `devbox.json` |
| `test:all` (alias `test`) | `test:unit`, then `test:mutation` |
| `pre-commit` | Refuses unless everything is staged, then `fix`, `lint`, `analyze`, `test:unit`, then `git add -A`; the hook and `task agent:land` run it |
| `check` | `fix:check`, `lint`, `analyze`, `test:all`; for CI |

Parallel agent sessions each work in a slot of the agent worktree pool (`task agent:start`; see `~/projects/go/agent-worktrees/README.md`), configured by `.config/agent-worktrees.toml`. A slot is at `~/agent-worktrees/php/rector-rules/replace-scalar-conversion-functions-with-casts/slot-NN`, so a path to anything outside the repository must not be relative.

@~/projects/go/agent-worktrees/AGENT.md
