<?php

namespace App\Enums;

enum FabricClassificationLabel: string
{
    case VERY_DENSE = 'very_dense';
    case DENSE = 'dense';
    case MEDIUM = 'medium';
    case OPEN = 'open';
    case VERY_OPEN = 'very_open';
}
