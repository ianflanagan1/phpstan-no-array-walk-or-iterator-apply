# phpstan-no-array-walk-or-iterator-apply

A PHPStan rule that reports `array_walk()`, `array_walk_recursive()` and `iterator_apply()`. Each runs a function only for its effect, which a `foreach` loop shows plainly.

## Installation

```sh
composer require --dev ianflanagan1/phpstan-no-array-walk-or-iterator-apply
```

With [phpstan/extension-installer](https://github.com/phpstan/extension-installer) the package is enabled automatically. Otherwise, include it in your `phpstan.neon`:

```neon
includes:
    - vendor/ianflanagan1/phpstan-no-array-walk-or-iterator-apply/rules.neon
```

Requires PHP 8.3+ and PHPStan 2.4+.

## What it reports

| Identifier | Reports |
|---|---|
| `noArrayWalkOrIteratorApply.use` | `array_walk()`, `array_walk_recursive()`, `iterator_apply()` |

A use is found however it is written: a call, a first-class callable such as `array_walk(...)`, or a callable named in a string or an array. A method is found on any class below the one listed.

## Development

The tools come from [devbox](https://www.jetify.com/devbox) and the tasks from [Task](https://taskfile.dev):

```sh
devbox run -- task setup   # once after cloning: install the Composer dependencies and turn on the git pre-commit hook
devbox run -- task check   # PHP-CS-Fixer, PHPStan, PHPUnit and Infection, failing on any problem
```

Before each commit the hook runs `task pre-commit`, which formats with PHP-CS-Fixer, then runs PHPStan and PHPUnit. Stage everything first (`git add -A`): the hook refuses a commit that leaves changes unstaged or files untracked.

To run parallel Claude Code sessions, each in its own worktree, start each with `task agent:start` from the repository root. That needs the agent-worktrees repository checked out at `~/projects/go/agent-worktrees`; the other tasks work without it.

The tests in `tests/` are built on PHPStan's `RuleTestCase`, with fixture files in `tests/data/`. The fixtures break the rule on purpose, so PHPStan and PHP-CS-Fixer skip them.

## License

MIT
