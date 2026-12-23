<?php
declare(strict_types=1);

namespace MarketoSDK\Enums;

enum FilterMatchType: string
{
    case All = 'all';
    case Any = 'any';
    case Custom = 'custom';
}
