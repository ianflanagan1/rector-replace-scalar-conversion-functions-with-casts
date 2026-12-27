<?php

namespace App;

function convert(string $s): mixed
{
    return \App\Missing\intval($s);
}
