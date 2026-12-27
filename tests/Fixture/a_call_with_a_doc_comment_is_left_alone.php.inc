<?php

namespace App;

function convert(string $s): mixed
{
    return intval(/** pence */ $s);
}
