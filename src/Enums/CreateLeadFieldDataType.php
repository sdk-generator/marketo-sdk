<?php
declare(strict_types=1);

namespace MarketoSDK\Enums;

enum CreateLeadFieldDataType: string
{
    case Boolean = 'boolean';
    case Currency = 'currency';
    case Date = 'date';
    case Datetime = 'datetime';
    case Email = 'email';
    case FloatModel = 'float';
    case Integer = 'integer';
    case Percent = 'percent';
    case Phone = 'phone';
    case Score = 'score';
    case StringModel = 'string';
    case Url = 'url';
}
