<?php

declare(strict_types=1);

namespace MarketoSDK\Enums;

/**
 * Filter program membership records for a given nurture cadence
 *
 * Used by:
 * - ExportProgramMemberFilter.NurtureCadence
 */
enum NurtureCadenceEnum: string
{
    case Normal = 'normal';
    case Paused = 'paused';
}
