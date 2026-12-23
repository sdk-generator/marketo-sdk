<?php
declare(strict_types=1);

namespace MarketoSDK\Enums;

enum FormUsedByResponseStatus: string
{
    case Approved = 'approved';
    case Draft = 'draft';
}
