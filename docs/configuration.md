# Configuration

The paths removed come from three places; the first one set wins.

| Source | Example | Scope |
|---|---|---|
| `COMPOSER_DIST_SCRUB_PATHS` | `.claude,.codex,PROJECT.md` | One run, or a shell |
| A project's `composer.json` `extra` | `{"simtabi/composer-dist-scrub": {"paths": [".claude"]}}` | One project |
| The defaults | `.claude`, `.codex`, `.cursor`, `.gemini`, `.windsurf` | Everywhere |

## Paths

A path names a folder or a file at the **root of the package**: `.claude` removes `.claude/` and everything in
it, `PROJECT.md` removes that one file. Matching is by whole name, so `.claude` does not touch `.claudeignore`,
and a folder of the same name deeper in the package (`src/.claude/`) is kept. Paths containing `..` are
ignored.

## Turning it off

```bash
COMPOSER_DIST_SCRUB_PATHS='' composer update
```

An empty variable means no paths, for that run.

---

[← Docs index](../README.md#documentation)
