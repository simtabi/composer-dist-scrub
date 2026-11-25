# Contributing

Thanks for helping. Keep each pull request to one change, with a test that failed before it.

## Local setup

```bash
composer update
composer test     # PHPUnit
composer lint     # Pint --test, then PHPStan at max level
composer format   # Pint, fixing what it reports
```

## Conventions

- `final` classes, `declare(strict_types=1)`, typed signatures.
- `DistScrubber` knows nothing about Composer; `Plugin` only wires it to Composer's events. Keep it that way,
  so the archive logic stays testable without a Composer instance.
- Tests build their zip archives at run time; no binary fixtures are committed.
- Add a `CHANGELOG.md` line under `[Unreleased]` for anything a user would notice.
- No AI or assistant attribution in commits or pull requests.
