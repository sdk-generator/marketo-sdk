<?php
declare(strict_types=1);

namespace MarketoSDK\Enums\Rest\Asset\V1\Folder\ById\ContentJson\Get;

enum QueryType: string
{
    case Folder = 'Folder';
    case Program = 'Program';
}
