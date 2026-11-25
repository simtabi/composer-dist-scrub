# Installation

The plugin is installed once per machine, globally, from its local checkout; it is not on Packagist.

## Install

```bash
composer global config repositories.composer-dist-scrub path ~/Artisan/projects/opensource/simtabi/packages/composer-dist-scrub
composer global config allow-plugins.simtabi/composer-dist-scrub true
composer global require simtabi/composer-dist-scrub:@dev
```

The path repository symlinks the checkout into Composer's global `vendor/`, so a change to the checkout takes
effect on the next Composer run.

## Check it is loaded

```bash
composer global show simtabi/composer-dist-scrub
```

## Remove

```bash
composer global remove simtabi/composer-dist-scrub
```

Packages already unpacked keep their scrubbed state until they are reinstalled.

---

[← Docs index](../README.md#documentation)
