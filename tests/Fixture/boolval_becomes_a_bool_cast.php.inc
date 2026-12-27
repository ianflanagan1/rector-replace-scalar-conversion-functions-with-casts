<?php

namespace App;

function convert(string $s): mixed
{
    return boolval($s);
}

?>
-----
<?php

namespace App;

function convert(string $s): mixed
{
    return (bool) $s;
}

?>
