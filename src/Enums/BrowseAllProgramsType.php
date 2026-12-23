<?php
declare(strict_types=1);

namespace MarketoSDK\Enums;

enum BrowseAllProgramsType: string
{
    case Event = 'event';
    case Nurture = 'nurture';
    case Program = 'program';
    case Webinar = 'webinar';
}
