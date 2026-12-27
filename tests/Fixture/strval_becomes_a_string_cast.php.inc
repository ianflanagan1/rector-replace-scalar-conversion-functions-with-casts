<?php

namespace App;

function convert(int $i): mixed
{
    return strval($i);
}

?>
-----
<?php

namespace App;

function convert(int $i): mixed
{
    return (string) $i;
}

?>
