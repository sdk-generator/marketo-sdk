<?php

declare(strict_types=1);

namespace MarketoSDK\Enums\Status;

/**
 * Status of the operation performed on the record
 *
 * Used by:
 * - ProgramMemberStatusResponse.Status
 */
enum StatusResponseEnum: string
{
    case Skipped = 'skipped';
    case Updated = 'updated';
}
