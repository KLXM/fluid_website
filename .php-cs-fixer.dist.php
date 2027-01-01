<?php

use PhpCsFixer\Finder;
use Redaxo\PhpCsFixerConfig\Config;

$finder = new Finder()
    ->in([__DIR__ . '/src'])
;

return Config::redaxo6()
    ->setFinder($finder)
;
