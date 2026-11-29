<?php

declare(strict_types=1);

$root = dirname(__DIR__);
$lock = json_decode((string) file_get_contents($root.'/composer.lock'), true, 512, JSON_THROW_ON_ERROR);

function gitRead(string $directory, array $arguments): string
{
    $process = proc_open(array_merge(['git', '-C', $directory], $arguments), [
        0 => ['pipe', 'r'], 1 => ['pipe', 'w'], 2 => ['pipe', 'w'],
    ], $pipes);
    if (!is_resource($process)) {
        throw new RuntimeException('Cannot start Git');
    }
    fclose($pipes[0]);
    $output = stream_get_contents($pipes[1]);
    $error = stream_get_contents($pipes[2]);
    fclose($pipes[1]);
    fclose($pipes[2]);
    if (proc_close($process) !== 0 || false === $output) {
        throw new RuntimeException('Git verification failed: '.$directory.' '.trim((string) $error));
    }

    return trim($output);
}

$count = 0;
foreach (array_merge($lock['packages'], $lock['packages-dev']) as $package) {
    if ('path' !== ($package['dist']['type'] ?? null)) {
        continue;
    }

    $relative = $package['dist']['url'] ?? '';
    $reference = $package['dist']['reference'] ?? '';
    if (!preg_match('~^\.\./[A-Za-z][A-Za-z0-9_-]*$~D', $relative) || !preg_match('/^[0-9a-f]{40}$/D', $reference)) {
        throw new RuntimeException('Invalid path dependency: '.$package['name']);
    }
    $directory = realpath($root.'/'.$relative);
    if (false === $directory || dirname($directory) !== dirname($root)) {
        throw new RuntimeException('Missing or outside contour: '.$relative);
    }
    $manifest = json_decode((string) file_get_contents($directory.'/composer.json'), true, 512, JSON_THROW_ON_ERROR);
    if (($manifest['name'] ?? null) !== $package['name']
        || gitRead($directory, ['rev-parse', 'HEAD']) !== $reference
        || gitRead($directory, ['--no-optional-locks', 'status', '--porcelain=v1', '--untracked-files=all']) !== '') {
        throw new RuntimeException('Path dependency drift: '.$package['name']);
    }

    echo $package['name'].' '.$reference.PHP_EOL;
    ++$count;
}
if (0 === $count) {
    throw new RuntimeException('No path dependency pins verified');
}

echo 'LOCKED_PATHS_PASS '.$count.PHP_EOL;

if (in_array('--installed', $argv, true)) {
    require $root.'/vendor/autoload.php';
    $installed = 0;
    foreach (array_merge($lock['packages'], $lock['packages-dev']) as $package) {
        $name = $package['name'];
        $reference = $package['source']['reference'] ?? $package['dist']['reference'] ?? null;
        if (!\Composer\InstalledVersions::isInstalled($name)
            || (null !== $reference && \Composer\InstalledVersions::getReference($name) !== $reference)
            || \Composer\InstalledVersions::getPrettyVersion($name) !== $package['version']) {
            throw new RuntimeException('Installed dependency drift: '.$name);
        }
        $path = \Composer\InstalledVersions::getInstallPath($name);
        if ('metapackage' !== ($package['type'] ?? null) && (null === $path || !is_file($path.'/composer.json'))) {
            throw new RuntimeException('Missing installed dependency: '.$name);
        }
        if ('path' === ($package['dist']['type'] ?? null)
            && realpath((string) $path) !== realpath($root.'/'.$package['dist']['url'])) {
            throw new RuntimeException('Installed path target drift: '.$name);
        }
        ++$installed;
    }
    echo 'LOCKED_INSTALLED_GRAPH_PASS '.$installed.PHP_EOL;
}
