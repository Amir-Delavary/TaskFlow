<?php

namespace App\Http\Enums;

enum TaskStatus: string
{
    case OPEN = 'open';
    case CLOSE = 'close';
}
