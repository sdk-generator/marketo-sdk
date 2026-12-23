<?php
declare(strict_types=1);

namespace MarketoSDK\Enums;

enum SortByColumn: string
{
    case Name = 'name';
    case UpdatedAt = 'updatedAt';
    case UpdatedAt2 = 'updated_at';
}
