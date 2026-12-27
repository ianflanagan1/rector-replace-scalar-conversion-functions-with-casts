<?php

namespace App;

function convert(): mixed
{
    return strval(value: 5);
}

?>
-----
<?php

namespace App;

function convert(): mixed
{
    return (string) 5;
}

?>
