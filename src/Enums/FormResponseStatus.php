<?php
declare(strict_types=1);

namespace MarketoSDK\Enums;

enum FormResponseStatus: string
{
    case Created = 'created';
    case Skipped = 'skipped';
    case Updated = 'updated';
}
