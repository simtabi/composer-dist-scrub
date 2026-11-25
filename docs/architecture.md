# Architecture

Two classes: `DistScrubber` edits a zip archive and knows nothing about Composer, and `Plugin` connects it to
Composer's `post-file-download` event.

## Where it runs

Composer's `FileDownloader` fetches a package's archive (or copies it from the cache), verifies its SHA-1
checksum when the package declares one, and then dispatches `post-file-download` with the archive's path.
Only after that does it unpack the archive into `vendor/`. The plugin runs in that gap.

## Why that is safe

- **The checksum is already verified.** It is checked before the event, against the archive as published.
- **The cache is untouched.** Composer copies a fresh download into its cache before the event, and a cache
  hit is copied out to a working file first. The plugin only ever edits that working file.
- **Only the archive root.** A GitHub zipball puts the whole package under one top-level folder
  (`vendor-package-sha/`), which is treated as the root. Nothing deeper is matched, so a package's own
  fixtures that happen to be named `.claude/` survive.
- **Zip only.** Anything without a zip signature (a tarball, a missing file) is left alone.

## Why a plugin, not a patch

The failure happens while Composer extracts the archive, before any post-install script or patching plugin
could run, so the archive has to change between download and extraction. `post-file-download` is the one
documented hook there.

---

[← Docs index](../README.md#documentation)
