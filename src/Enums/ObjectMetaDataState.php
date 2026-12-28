<?php
declare(strict_types=1);

namespace MarketoSDK\Enums;

enum ObjectMetaDataState: string
{
    case Approved = 'approved';
    case ApprovedWithDraft = 'approvedWithDraft';
    case Draft = 'draft';
}
