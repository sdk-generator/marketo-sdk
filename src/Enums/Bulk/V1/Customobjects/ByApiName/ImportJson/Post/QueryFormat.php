<?php
declare(strict_types=1);

namespace MarketoSDK\Enums\Bulk\V1\Customobjects\ByApiName\ImportJson\Post;

enum QueryFormat: string
{
    case Csv = 'csv';
    case Ssv = 'ssv';
    case Tsv = 'tsv';
}
