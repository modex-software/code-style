<?php

declare(strict_types=1);

$root = \dirname(__DIR__, 2);

/** @var \Composer\Autoload\ClassLoader $loader */
$loader = require $root . '/vendor/autoload.php';

// php-cs-fixer/shim ships PHP CS Fixer only as a PHAR. Psalm resolves class files through realpath(), which fails
// for phar:// paths, so the PHAR's `src/` is unpacked to disk. Its unprefixed vendor/ is skipped: it would shadow
// Psalm's own dependencies.
$pharFile = $root . '/vendor/php-cs-fixer/shim/php-cs-fixer.phar';
$target = $root . '/runtime/php-cs-fixer/' . \md5_file($pharFile);

if (!\is_dir($target . '/src')) {
    $phar = new \Phar($pharFile);

    $prefix = $phar->getPath() . 'psalm-autoload.php/';

    var_dump([
        'phar_path' => $phar->getPath(),
        'phar_stub' => $phar->getStub(),
        'phar_prefix' => $prefix,
        'target' => $target,
        'src_exists' => is_dir($target . '/src'),
        'src_files' => is_dir($target . '/src')
            ? count(iterator_to_array(
                new RecursiveIteratorIterator(
                    new RecursiveDirectoryIterator($target . '/src')
                )
            ))
            : 0,
    ]);

    $files = [];
    foreach (new \RecursiveIteratorIterator($phar) as $file) {
        $path = \substr($file->getPathname(), \strlen('phar://' . $prefix));
        \str_starts_with($path, 'src/') and $files[] = $path;
    }

    $phar->extractTo($target, $files, true);
}

$loader->addPsr4('PhpCsFixer\\', $target . '/src');
