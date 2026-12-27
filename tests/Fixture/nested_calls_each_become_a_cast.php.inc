<?php

namespace App;

function convert(string $s): mixed
{
    return strval(intval($s));
}

?>
-----
<?php

namespace App;

function convert(string $s): mixed
{
    return (string) (int) $s;
}

?>
