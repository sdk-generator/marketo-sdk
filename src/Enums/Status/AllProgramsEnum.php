<?php

declare(strict_types=1);

namespace MarketoSDK\Enums\Status;

/**
 * Status of the program. Only valid for Email and engagement program types.
 *
 * Used by:
 * - BrowseAllPrograms.Status
 * - ProgramResponse.Status
 */
enum AllProgramsEnum: string
{
    case Locked = 'locked';
    case Off = 'off';
    case On = 'on';
    case Unlocked = 'unlocked';
}
