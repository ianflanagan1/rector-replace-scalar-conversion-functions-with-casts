<?php

namespace App;

function convert(string $s, object $o): mixed
{
    return [$o->intval($s), Numbers::intval($s)];
}
