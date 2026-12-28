<?php
declare(strict_types=1);

namespace MarketoSDK\Enums;

enum QueryFormat: string
{
    case Csv = 'csv';
    case Ssv = 'ssv';
    case Tsv = 'tsv';
}
