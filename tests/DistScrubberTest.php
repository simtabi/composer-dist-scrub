<?php

declare(strict_types=1);

namespace Simtabi\ComposerDistScrub\Tests;

use ZipArchive;
use PHPUnit\Framework\TestCase;
use Simtabi\ComposerDistScrub\Plugin;
use Simtabi\ComposerDistScrub\DistScrubber;

final class DistScrubberTest extends TestCase
{
    /** @var list<string> */
    private array $files = [];

    protected function tearDown(): void
    {
        foreach ($this->files as $file) {
            @unlink($file);
        }
    }

    public function test_it_removes_agent_folders_under_a_github_zipball_root_and_keeps_the_rest(): void
    {
        $zip = $this->zip([
            'pestphp-pest-ff12921/.claude/agents/one.md' => 'agent',
            'pestphp-pest-ff12921/.claude/agents/two.md' => 'agent',
            'pestphp-pest-ff12921/.codex/hooks.json'     => '{}',
            'pestphp-pest-ff12921/src/Pest.php'          => '<?php',
            'pestphp-pest-ff12921/composer.json'         => '{}',
        ]);

        $removed = (new DistScrubber())->scrub($zip, Plugin::DEFAULT_PATHS);

        self::assertSame(['.claude', '.codex'], $removed);
        self::assertSame(['pestphp-pest-ff12921/composer.json', 'pestphp-pest-ff12921/src/Pest.php'], $this->names($zip));
    }

    public function test_it_reads_an_archive_without_a_single_top_folder_from_its_root(): void
    {
        $zip = $this->zip(['.claude/agents/a.md' => 'x', 'src/A.php' => '<?php', 'README.md' => '#']);

        self::assertSame(['.claude'], (new DistScrubber())->scrub($zip, ['.claude']));
        self::assertSame(['README.md', 'src/A.php'], $this->names($zip));
    }

    public function test_it_leaves_a_same_named_folder_deeper_in_the_package_alone(): void
    {
        $zip = $this->zip(['pkg/src/.claude/keep.md' => 'x', 'pkg/tests/fixtures/.codex/keep.json' => '{}', 'pkg/src/A.php' => '<?php']);

        self::assertSame([], (new DistScrubber())->scrub($zip, Plugin::DEFAULT_PATHS));
        self::assertCount(3, $this->names($zip));
    }

    public function test_it_removes_named_files_too_and_matches_whole_names_only(): void
    {
        $zip = $this->zip(['pkg/PROJECT.md' => '#', 'pkg/PROJECT.md.dist' => '#', 'pkg/.claudeignore' => '', 'pkg/src/A.php' => '<?php']);

        self::assertSame(['PROJECT.md'], (new DistScrubber())->scrub($zip, ['PROJECT.md', '.claude']));
        self::assertSame(['pkg/.claudeignore', 'pkg/PROJECT.md.dist', 'pkg/src/A.php'], $this->names($zip));
    }

    public function test_it_is_idempotent_and_ignores_what_it_cannot_or_must_not_touch(): void
    {
        $zip = $this->zip(['pkg/.claude/a.md' => 'x', 'pkg/src/A.php' => '<?php']);
        $scrubber = new DistScrubber();

        self::assertSame(['.claude'], $scrubber->scrub($zip, ['.claude']));
        self::assertSame([], $scrubber->scrub($zip, ['.claude']));
        // Traversal-shaped and empty paths are dropped, not matched.
        self::assertSame([], $scrubber->scrub($zip, ['../pkg', '', '/']));

        $tar = $this->temp('.tar.gz');
        file_put_contents($tar, "\x1f\x8b not a zip");
        self::assertSame([], $scrubber->scrub($tar, ['.claude']));
        self::assertSame([], $scrubber->scrub('/no/such/file.zip', ['.claude']));
    }

    /** @param array<string, string> $entries */
    private function zip(array $entries): string
    {
        $file = $this->temp('.zip');
        $zip = new ZipArchive();
        self::assertTrue($zip->open($file, ZipArchive::CREATE | ZipArchive::OVERWRITE));

        foreach ($entries as $name => $contents) {
            $zip->addFromString($name, $contents);
        }

        $zip->close();

        return $file;
    }

    /** @return list<string> */
    private function names(string $file): array
    {
        $zip = new ZipArchive();
        self::assertTrue($zip->open($file));
        $names = [];

        for ($i = 0; $i < $zip->numFiles; $i++) {
            $names[] = (string) $zip->getNameIndex($i);
        }

        $zip->close();
        sort($names);

        return $names;
    }

    private function temp(string $suffix): string
    {
        $file = sys_get_temp_dir() . '/dist-scrub-' . bin2hex(random_bytes(6)) . $suffix;
        $this->files[] = $file;

        return $file;
    }
}
