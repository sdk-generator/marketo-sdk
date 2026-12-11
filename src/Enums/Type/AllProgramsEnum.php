<?php

declare(strict_types=1);

namespace MarketoSDK\Enums\Type;

/**
 * Type of the program
 *
 * Used by:
 * - BrowseAllPrograms.Type
 */
enum AllProgramsEnum: string
{
    case Event = 'event';
    case Nurture = 'nurture';
    case Program = 'program';
    case Webinar = 'webinar';
}
