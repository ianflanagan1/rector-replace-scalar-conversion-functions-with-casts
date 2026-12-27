<?php

namespace App;

function convert(array $a): mixed
{
    return array_map(intval(...), $a);
}
