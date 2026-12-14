<?php

declare(strict_types=1);

use Rector\Caching\ValueObject\Storage\FileCacheStorage;
use Rector\Config\RectorConfig;

return RectorConfig::configure()
  ->withCache('./var/cache/rector', FileCacheStorage::class)
  ->withPaths(['./src'])
  ->withParallel(timeoutSeconds: 180, jobSize: 10)
  ->withImportNames()
  ->withPhpSets()
  ->withSkip([
    Rector\PostRector\Rector\NameImportingPostRector::class => [
      './src/OidcClient.php',
    ],
    Rector\Php55\Rector\String_\StringClassNameToClassConstantRector::class => [
      './config/**',
      './src/OidcClient.php',
    ],
  ]);
