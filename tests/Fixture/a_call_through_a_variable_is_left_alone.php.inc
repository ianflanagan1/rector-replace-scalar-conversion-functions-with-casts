<?php

namespace App;

function convert(string $s, callable $f): mixed
{
    return $f($s);
}
