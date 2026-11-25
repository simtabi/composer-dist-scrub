# Getting started

Once installed globally, the plugin runs on every Composer install and needs no configuration.

## What happens on an install

For each package Composer downloads as a zip:

1. Composer downloads the archive and verifies its checksum.
2. The plugin removes the configured folders and files from the root of that archive.
3. Composer unpacks what is left into `vendor/`.

The Composer cache keeps the archive as published; only the copy being unpacked is changed.

## Seeing it work

```bash
composer reinstall pestphp/pest -v
```

prints, for a package that shipped agent folders:

```text
    dist-scrub: removed .claude, .codex from pestphp/pest
```

## Why it exists

Some packages forget to export-ignore their coding-agent folders. `pestphp/pest` 5.x ships `.claude/agents/`
and `.codex/hooks.json` in its archive, for example. Those folders then sit in every consumer's `vendor/`.
Under a sandbox that guards agent definitions, they cannot be written at all, and the install fails with
`ZipArchive::extractTo(…): Operation not permitted`.

---

[← Docs index](../README.md#documentation)
