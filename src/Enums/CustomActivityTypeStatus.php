<?php
declare(strict_types=1);

namespace MarketoSDK\Enums;

enum CustomActivityTypeStatus: string
{
    case ApprovedWithDraft = 'approved with draft';
    case Approved = 'approved';
    case Deleted = 'deleted';
    case Draft = 'draft';
}
