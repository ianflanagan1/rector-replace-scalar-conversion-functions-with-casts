<?php

namespace App;

function convert(string $s): mixed
{
    return IntVal($s);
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
