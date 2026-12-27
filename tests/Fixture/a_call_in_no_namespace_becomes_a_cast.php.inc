<?php

function convert(string $s): mixed
{
    return intval($s);
}

?>
-----
<?php

function convert(string $s): mixed
{
    return (int) $s;
}

?>
