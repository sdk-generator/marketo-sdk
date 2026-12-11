<?php

declare(strict_types=1);

namespace MarketoSDK\Enums\Status;

/**
 * State of the activity type
 *
 * Used by:
 * - CustomActivityType.Status
 */
enum ActivityTypeEnum: string
{
    case ApprovedWithDraft = 'approved with draft';
    case Approved = 'approved';
    case Deleted = 'deleted';
    case Draft = 'draft';
}
