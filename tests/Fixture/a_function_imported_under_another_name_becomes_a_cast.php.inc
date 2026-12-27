<?php

namespace App;

use function intval as toInt;

function convert(string $s): mixed
{
    return toInt($s);
}

?>
-----
<?php

namespace App;

use function intval as toInt;

function convert(string $s): mixed
{
    return (int) $s;
}

?>
