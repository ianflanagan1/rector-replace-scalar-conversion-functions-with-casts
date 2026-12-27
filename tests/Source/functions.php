<?php

declare(strict_types=1);

namespace IanFlanagan\RectorRules\ReplaceScalarConversionFunctionsWithCasts\Tests\Source;

function intval(string $s): int
{
    return strlen($s);
}
