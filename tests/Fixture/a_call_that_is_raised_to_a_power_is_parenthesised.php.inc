<?php

namespace App;

function convert(string $s): mixed
{
    return intval($s) ** 2;
}

?>
-----
<?php

namespace App;

function convert(string $s): mixed
{
    return ((int) $s) ** 2;
}

?>
