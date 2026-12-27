<?php

namespace App;

function convert(int $i): mixed
{
    return strval($i)[0];
}

?>
-----
<?php

namespace App;

function convert(int $i): mixed
{
    return ((string) $i)[0];
}

?>
