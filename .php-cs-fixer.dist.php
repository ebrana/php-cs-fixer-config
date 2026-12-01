<?php

declare(strict_types=1);

use Ebrana\CsFixerConfig\Config;
use PhpCsFixer\Finder;

$finder = (new Finder())
    ->in(__DIR__.'/src')
    ->append([__FILE__]);

return Config::create($finder)->setCacheFile(__DIR__.'/.php-cs-fixer.cache');
