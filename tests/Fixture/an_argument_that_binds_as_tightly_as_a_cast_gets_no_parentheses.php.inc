<?php

namespace App;

function convert(mixed $o): mixed
{
    return [
        intval($o),
        intval($o[0]),
        intval($o->pence),
        intval($o?->pence),
        intval(Price::$pence),
        intval(Price::PENCE),
        intval(PHP_INT_MAX),
        intval($o->pence()),
        intval([1]),
        intval('5'),
        intval(-$o),
        intval(+$o),
        intval((float) $o),
    ];
}

?>
-----
<?php

namespace App;

function convert(mixed $o): mixed
{
    return [
        (int) $o,
        (int) $o[0],
        (int) $o->pence,
        (int) $o?->pence,
        (int) Price::$pence,
        (int) Price::PENCE,
        (int) PHP_INT_MAX,
        (int) $o->pence(),
        (int) [1],
        (int) '5',
        (int) -$o,
        (int) +$o,
        (int) (float) $o,
    ];
}

?>
