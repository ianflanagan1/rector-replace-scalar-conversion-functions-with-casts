<?php

declare(strict_types=1);

use IanFlanagan\RectorRules\ReplaceScalarConversionFunctionsWithCasts\ReplaceScalarConversionFunctionsWithCastsRector;
use Rector\Config\RectorConfig;

return RectorConfig::configure()
    // Declares a function of a namespace with the name of one of PHP's
    ->withBootstrapFiles([__DIR__ . '/bootstrap.php'])
    ->withRules([ReplaceScalarConversionFunctionsWithCastsRector::class]);
