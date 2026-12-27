<?php

namespace IanFlanagan\RectorRules\ReplaceScalarConversionFunctionsWithCasts\Tests\Source;

function convert(string $s): mixed
{
    return [intval($s), namespace\intval($s)];
}
