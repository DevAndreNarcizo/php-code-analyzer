<?php

declare(strict_types=1);

namespace DevAndreNarcizo\CodeAnalyzer\File;

use Symfony\Component\Finder\Finder;

final class FileFinder
{
    /** @return list<string> */
    public function phpFiles(string $path): array
    {
        $finder = Finder::create()->files()->name('*.php')->exclude('vendor')->in($path);

        return array_map(
            static fn (\SplFileInfo $file): string => $file->getRealPath() ?: $file->getPathname(),
            iterator_to_array($finder, false),
        );
    }
}
