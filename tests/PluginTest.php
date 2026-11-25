<?php

declare(strict_types=1);

namespace Simtabi\ComposerDistScrub\Tests;

use ZipArchive;
use Composer\Composer;
use Composer\IO\BufferIO;
use Composer\Package\RootPackage;
use Composer\Package\CompletePackage;
use PHPUnit\Framework\TestCase;
use Composer\Plugin\PluginEvents;
use Composer\Plugin\PostFileDownloadEvent;
use Simtabi\ComposerDistScrub\Plugin;
use Symfony\Component\Console\Output\OutputInterface;

final class PluginTest extends TestCase
{
    private string|false $env;

    protected function setUp(): void
    {
        $this->env = getenv('COMPOSER_DIST_SCRUB_PATHS');
        putenv('COMPOSER_DIST_SCRUB_PATHS');
    }

    protected function tearDown(): void
    {
        $this->env === false ? putenv('COMPOSER_DIST_SCRUB_PATHS') : putenv('COMPOSER_DIST_SCRUB_PATHS=' . $this->env);
    }

    public function test_it_listens_for_downloads(): void
    {
        self::assertSame([PluginEvents::POST_FILE_DOWNLOAD => 'onPostFileDownload'], Plugin::getSubscribedEvents());
    }

    public function test_it_scrubs_a_downloaded_package_archive_and_says_so_when_verbose(): void
    {
        $file = $this->archive();
        $io = new BufferIO('', OutputInterface::VERBOSITY_VERBOSE);
        $plugin = new Plugin();
        $plugin->activate($this->composer([]), $io);

        $plugin->onPostFileDownload(new PostFileDownloadEvent(PluginEvents::POST_FILE_DOWNLOAD, $file, null, 'https://example.test/pest.zip', 'package', new CompletePackage('pestphp/pest', '5.3.7.0', 'v5.3.7')));

        self::assertSame(['pkg/src/A.php'], $this->names($file));
        self::assertStringContainsString('removed .claude, .codex from pestphp/pest', $io->getOutput());
        unlink($file);
    }

    public function test_it_leaves_metadata_downloads_alone(): void
    {
        $file = $this->archive();
        $plugin = new Plugin();
        $plugin->activate($this->composer([]), new BufferIO());

        $plugin->onPostFileDownload(new PostFileDownloadEvent(PluginEvents::POST_FILE_DOWNLOAD, $file, null, 'https://repo.packagist.org/p2/x.json', 'metadata', []));

        self::assertCount(3, $this->names($file));
        unlink($file);
    }

    public function test_the_environment_variable_overrides_the_project_which_overrides_the_defaults(): void
    {
        self::assertSame(Plugin::DEFAULT_PATHS, Plugin::paths(false, null));
        self::assertSame(['PROJECT.md', '.temp'], Plugin::paths(false, ['PROJECT.md', '.temp', 3, '']));
        self::assertSame(['.claude'], Plugin::paths(' .claude , ', ['PROJECT.md']));
        // Empty: nothing is scrubbed, the way to switch it off for one run.
        self::assertSame([], Plugin::paths('', ['PROJECT.md']));
    }

    public function test_it_reads_paths_from_the_project_extra(): void
    {
        $file = $this->archive();
        $plugin = new Plugin();
        $plugin->activate($this->composer(['simtabi/composer-dist-scrub' => ['paths' => ['.codex']]]), new BufferIO());

        $plugin->onPostFileDownload(new PostFileDownloadEvent(PluginEvents::POST_FILE_DOWNLOAD, $file, null, 'https://example.test/pest.zip', 'package', new CompletePackage('pestphp/pest', '5.3.7.0', 'v5.3.7')));

        self::assertSame(['pkg/.claude/agents/a.md', 'pkg/src/A.php'], $this->names($file));
        unlink($file);
    }

    /** @param array<string, mixed> $extra */
    private function composer(array $extra): Composer
    {
        $root = new RootPackage('acme/app', '1.0.0.0', '1.0.0');
        $root->setExtra($extra);
        $composer = new Composer();
        $composer->setPackage($root);

        return $composer;
    }

    private function archive(): string
    {
        $file = sys_get_temp_dir() . '/dist-scrub-plugin-' . bin2hex(random_bytes(6)) . '.zip';
        $zip = new ZipArchive();
        $zip->open($file, ZipArchive::CREATE | ZipArchive::OVERWRITE);
        $zip->addFromString('pkg/.claude/agents/a.md', 'x');
        $zip->addFromString('pkg/.codex/hooks.json', '{}');
        $zip->addFromString('pkg/src/A.php', '<?php');
        $zip->close();

        return $file;
    }

    /** @return list<string> */
    private function names(string $file): array
    {
        $zip = new ZipArchive();
        $zip->open($file);
        $names = [];

        for ($i = 0; $i < $zip->numFiles; $i++) {
            $names[] = (string) $zip->getNameIndex($i);
        }

        $zip->close();
        sort($names);

        return $names;
    }
}
