<?php

namespace App;

function convert(string $s): mixed
{
    return intval($s)/* pence */;
}

?>
-----
<?php

namespace App;

function convert(string $s): mixed
{
    return (int) $s/* pence */;
}

?>
