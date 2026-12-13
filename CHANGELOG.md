# Changelog

All notable changes to `simtabi/composer-dist-scrub` are documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/), and this project adheres to
[Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

### Changed

- Requires PHP 8.5 or later (was 8.3), so the test suite can move to PHPUnit 13, which needs PHP 8.4.1 or later.
  The CI matrix now tests PHP 8.5 only.

### Added

- A Composer plugin that removes `.claude`, `.codex`, `.cursor`, `.gemini` and `.windsurf` from the root of
  every package's zip archive after it downloads and before it is unpacked. GitHub zipballs' single top
  folder is treated as the root, and same-named folders deeper in a package are left alone.
- `COMPOSER_DIST_SCRUB_PATHS` (comma-separated; empty turns it off) and a project's
  `extra."simtabi/composer-dist-scrub".paths` to choose the paths.
- Verbose output naming what was removed from which package.
