<?php

declare(strict_types=1);

namespace MarketoSDK\Enums\Status;

/**
 * Status of the operation performed on the record
 *
 * Used by:
 * - ProgramMemberDeleteResponse.Status
 */
enum DeleteResponseEnum: string
{
    case Deleted = 'deleted';
    case Skipped = 'skipped';
}
