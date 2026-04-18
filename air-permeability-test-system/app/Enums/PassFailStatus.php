<?php

namespace App\Enums;

enum PassFailStatus: string
{
    case PASS = 'PASS';
    case FAIL = 'FAIL';
    case NO_TARGET_SPECIFICATION = 'NO_TARGET_SPECIFICATION';
}
