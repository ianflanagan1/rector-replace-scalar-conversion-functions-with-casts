<?php

namespace App;

function convert(string $s): mixed
{
    return doubleval($s);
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
