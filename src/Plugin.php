<?php

declare(strict_types=1);

namespace Simtabi\ComposerDistScrub;

use Composer\Composer;
use Composer\IO\IOInterface;
use Composer\Package\PackageInterface;
use Composer\Plugin\PluginEvents;
use Composer\Plugin\PluginInterface;
use Composer\Plugin\PostFileDownloadEvent;
use Composer\EventDispatcher\EventSubscriberInterface;

/**
 * Strips coding-agent folders from every package's dist archive after Composer downloads it and before it
 * is unpacked into vendor/.
 *
 * Composer verifies a dist's checksum before it fires post-file-download, and has already copied the
 * original into its cache, so the checksum still holds and the cache stays as published. The archive
 * this changes is the working copy Composer is about to unpack.
 *
 * Which paths: Plugin::DEFAULT_PATHS, replaced by the COMPOSER_DIST_SCRUB_PATHS environment variable
 * (comma-separated; empty turns the plugin off) or, for one project, by extra."simtabi/composer-dist-scrub".paths
 * in its composer.json.
 */
final class Plugin implements PluginInterface, EventSubscriberInterface
{
    /** Agent and editor folders a package has no reason to ship. */
    public const array DEFAULT_PATHS = ['.claude', '.codex', '.cursor', '.gemini', '.windsurf'];

    private ?IOInterface $io = null;

    /** @var list<string> */
    private array $paths = self::DEFAULT_PATHS;

    public function __construct(private readonly DistScrubber $scrubber = new DistScrubber()) {}

    public function activate(Composer $composer, IOInterface $io): void
    {
        $this->io = $io;
        $extra = $composer->getPackage()->getExtra()['simtabi/composer-dist-scrub'] ?? null;
        $this->paths = self::paths(getenv('COMPOSER_DIST_SCRUB_PATHS'), is_array($extra) ? ($extra['paths'] ?? null) : null);
    }

    public function deactivate(Composer $composer, IOInterface $io): void {}

    public function uninstall(Composer $composer, IOInterface $io): void {}

    /** @return array<string, string> */
    public static function getSubscribedEvents(): array
    {
        return [PluginEvents::POST_FILE_DOWNLOAD => 'onPostFileDownload'];
    }

    public function onPostFileDownload(PostFileDownloadEvent $event): void
    {
        $file = $event->getFileName();

        if ($event->getType() !== 'package' || $file === null) {
            return;
        }

        $removed = $this->scrubber->scrub($file, $this->paths);

        if ($removed !== [] && $this->io instanceof IOInterface) {
            $package = $event->getContext();
            $name = $package instanceof PackageInterface ? $package->getPrettyName() : 'a package';
            $this->io->writeError(sprintf('    <comment>dist-scrub</comment>: removed %s from %s', implode(', ', $removed), $name), true, IOInterface::VERBOSE);
        }
    }

    /**
     * The environment variable wins over the project's extra, which wins over the defaults. An empty variable
     * means none: the way to switch the plugin off for one run.
     *
     * @return list<string>
     */
    public static function paths(string|false $env, mixed $extra): array
    {
        if ($env !== false) {
            return array_values(array_filter(array_map('trim', explode(',', $env)), static fn(string $p): bool => $p !== ''));
        }

        if (is_array($extra)) {
            return array_values(array_filter($extra, static fn(mixed $p): bool => is_string($p) && $p !== ''));
        }

        return self::DEFAULT_PATHS;
    }
}
