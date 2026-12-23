<?php
declare(strict_types=1);

namespace MarketoSDK\Enums;

enum Status2: string
{
    case Added = 'added';
    case Created = 'created';
    case Deleted = 'deleted';
    case Removed = 'removed';
    case Skipped = 'skipped';
    case Updated = 'updated';
}
