<?php

namespace App\Enums;

enum CourseStatusEnums: string
{
    case OPEN = 'Open';
    case PAUSE = 'Pause';
    case COMPLETED = 'Completed';
}
