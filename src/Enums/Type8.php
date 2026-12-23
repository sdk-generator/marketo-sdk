<?php
declare(strict_types=1);

namespace MarketoSDK\Enums;

enum Type8: string
{
    case DefaultModel = 'default';
    case Event = 'event';
    case Nurture = 'nurture';
    case Webinar = 'webinar';
}
