<?php

namespace App;

function convert(string $s): mixed
{
    return intval($s,);
}

?>
-----
<?php

namespace App;

function convert(string $s): mixed
{
    return (int) $s;
}

?>
