# simtabi/composer-dist-scrub

No badges yet: the package is not on Packagist and has no CI history yet. Install it from a clone, as below.

> A Composer plugin that strips coding-agent folders (`.claude/`, `.codex/`, `.cursor/` …) out of package
> archives before Composer unpacks them into `vendor/`.

Composer 2.3+ on PHP 8.3+, with `ext-zip`. Installed globally, it applies to every project on the machine.

## Install

```bash
git clone https://github.com/simtabi/composer-dist-scrub.git ~/src/composer-dist-scrub
composer global config repositories.composer-dist-scrub path ~/src/composer-dist-scrub
composer global config allow-plugins.simtabi/composer-dist-scrub true
composer global require simtabi/composer-dist-scrub:@dev
```

Any directory works for the clone; the path repository points Composer at it.

## Quick start guide and usage

### Getting started

Nothing to configure. Once installed globally, every `composer install`, `update` and `require` on the machine
loads it, and each package archive is scrubbed after it downloads and before it is unpacked.

### Usage

```bash
composer update -v                      # each scrubbed package prints "dist-scrub: removed .claude from …"
COMPOSER_DIST_SCRUB_PATHS='' composer update             # off for one run
COMPOSER_DIST_SCRUB_PATHS='.claude,PROJECT.md' composer update   # exactly these paths for one run
```

The full walkthrough is in [getting started](docs/getting-started.md); everything else is under
[Documentation](#documentation).

## <a name="documentation"></a>Documentation

### Guides

- [Installation](docs/installation.md) — global install from a local path, and removal
- [Getting started](docs/getting-started.md) — what it does on an install, and how to see it
- [Configuration](docs/configuration.md) — the default paths, the environment variable, a project's `extra`

### Reference

- [Architecture](docs/architecture.md) — where in Composer's download it runs, and why that is safe

### Project

- [Release](docs/release.md) — versioning and how a release is cut
- [Changelog](CHANGELOG.md)

## Contributing & security

See [CONTRIBUTING.md](CONTRIBUTING.md). Report vulnerabilities privately, as [SECURITY.md](SECURITY.md) describes.

## License

MIT. See [LICENSE](LICENSE).
