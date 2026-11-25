<?php

declare(strict_types=1);

namespace Simtabi\ComposerDistScrub;

use ZipArchive;

/**
 * Removes named paths from the root of a package's zip archive, in place.
 *
 * A package's dist archive is a zip of its repository with export-ignore rules applied, and some packages
 * forget to export-ignore their coding-agent folders (.claude/, .codex/ …). Those land in every consumer's
 * vendor/ and, under a sandbox that guards agent definitions, cannot be written at all. Only the package
 * root is touched: GitHub zipballs put everything under one top-level folder (vendor-package-sha/), which
 * is treated as the root, and a path of the same name deeper in the package is left alone.
 */
final class DistScrubber
{
    /**
     * @param list<string> $paths root-relative names to remove: a folder (and everything in it) or a file
     *
     * @return list<string> the root-relative names it removed, sorted; empty when there was nothing to do
     */
    public function scrub(string $archive, array $paths): array
    {
        $paths = array_values(array_filter(array_map(static fn(string $p): string => trim($p, '/'), $paths), static fn(string $p): bool => $p !== '' && ! str_contains($p, '..')));

        if ($paths === [] || ! $this->isZip($archive)) {
            return [];
        }

        $zip = new ZipArchive();

        if ($zip->open($archive) !== true) {
            return [];
        }

        $names = [];

        for ($i = 0; $i < $zip->numFiles; $i++) {
            $name = $zip->getNameIndex($i);

            if (is_string($name)) {
                $names[$i] = $name;
            }
        }

        $prefix = $this->commonRoot($names);
        $removed = [];

        foreach ($names as $index => $name) {
            $relative = substr($name, strlen($prefix));

            foreach ($paths as $path) {
                if ($relative === $path || $relative === $path . '/' || str_starts_with($relative, $path . '/')) {
                    $zip->deleteIndex($index);
                    $removed[$path] = true;

                    break;
                }
            }
        }

        $zip->close();
        $removed = array_keys($removed);
        sort($removed);

        return $removed;
    }

    private function isZip(string $file): bool
    {
        $handle = is_file($file) ? fopen($file, 'rb') : false;

        if ($handle === false) {
            return false;
        }

        $magic = fread($handle, 4);
        fclose($handle);

        return $magic === "PK\x03\x04";
    }

    /**
     * The one top-level folder every entry sits in ("vendor-package-sha/"), or "" when there is none.
     *
     * @param array<int, string> $names
     */
    private function commonRoot(array $names): string
    {
        $root = null;

        foreach ($names as $name) {
            $slash = strpos($name, '/');

            if ($slash === false) {
                return '';
            }

            $first = substr($name, 0, $slash + 1);

            if ($root !== null && $first !== $root) {
                return '';
            }

            $root = $first;
        }

        return $root ?? '';
    }
}
