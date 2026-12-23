<?php
declare(strict_types=1);

namespace MarketoSDK\Enums;

enum GetEmailFullContentResponseStatus: string
{
    case Approved = 'approved';
    case Draft = 'draft';
}
