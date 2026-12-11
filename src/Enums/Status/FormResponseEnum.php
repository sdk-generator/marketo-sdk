<?php

declare(strict_types=1);

namespace MarketoSDK\Enums\Status;

/**
 * Used by:
 * - FormResponse.Status
 * - ProgramMemberDataResponse.Status
 */
enum FormResponseEnum: string
{
    case Created = 'created';
    case Skipped = 'skipped';
    case Updated = 'updated';
}
