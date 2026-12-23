<?php
declare(strict_types=1);

namespace MarketoSDK\Enums;

enum SmartListRulesFilterMatchType: string
{
    case All = 'all';
    case Any = 'any';
    case Custom = 'custom';
}
