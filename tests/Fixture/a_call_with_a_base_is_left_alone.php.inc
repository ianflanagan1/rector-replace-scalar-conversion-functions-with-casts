<?php

namespace App;

function convert(string $s): mixed
{
    return [intval($s, 16), intval($s, 10), intval(value: $s, base: 8), intval(base: 8, value: $s)];
}
