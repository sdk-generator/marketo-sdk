<?php
declare(strict_types=1);

namespace MarketoSDK\Enums;

enum State: string
{
    case Approved = 'approved';
    case ApprovedWithDraft = 'approvedWithDraft';
    case Draft = 'draft';
}
