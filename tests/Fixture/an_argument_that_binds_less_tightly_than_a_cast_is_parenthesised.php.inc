<?php

namespace App;

function convert(mixed $i): mixed
{
    return [
        boolval($i + 1),
        boolval($i ?: 2),
        boolval($j = $i),
        boolval(!$i),
        boolval(include 'pence.php'),
        boolval($i instanceof Price),
        boolval(fn () => $i),
        boolval(-($i + 1)),
        boolval((float) ($i + 1)),
    ];
}

?>
-----
<?php

namespace App;

function convert(mixed $i): mixed
{
    return [
        (bool) ($i + 1),
        (bool) ($i ?: 2),
        (bool) ($j = $i),
        (bool) (!$i),
        (bool) (include 'pence.php'),
        (bool) ($i instanceof Price),
        (bool) (fn () => $i),
        (bool) (-($i + 1)),
        (bool) ((float) ($i + 1)),
    ];
}

?>
