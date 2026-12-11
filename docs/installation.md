# Installation

The plugin is installed once per machine, globally, from a clone of the repository; it is not on Packagist.

## Install

```bash
git clone https://github.com/simtabi/composer-dist-scrub.git ~/src/composer-dist-scrub
composer global config repositories.composer-dist-scrub path ~/src/composer-dist-scrub
composer global config allow-plugins.simtabi/composer-dist-scrub true
composer global require simtabi/composer-dist-scrub:@dev
```

Any directory works for the clone; the path repository points Composer at it.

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
