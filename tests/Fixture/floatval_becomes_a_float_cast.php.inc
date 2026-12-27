<?php

namespace App;

function convert(string $s): mixed
{
    return floatval($s);
}

?>
-----
<?php

namespace App;

function convert(string $s): mixed
{
    return (float) $s;
}

?>
