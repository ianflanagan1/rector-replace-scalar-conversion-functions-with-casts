<?php

namespace App;

function convert(int $i): mixed
{
    return intval(max(1, /* the count */ $i));
}

?>
-----
<?php

namespace App;

function convert(int $i): mixed
{
    return (int) max(1, /* the count */ $i);
}

?>
