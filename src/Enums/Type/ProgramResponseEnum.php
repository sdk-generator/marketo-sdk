<?php

declare(strict_types=1);

namespace MarketoSDK\Enums\Type;

/**
 * Type of the program
 *
 * Used by:
 * - ProgramResponse.Type
 */
enum ProgramResponseEnum: string
{
    case Default_ = 'default';
    case Event = 'event';
    case Nurture = 'nurture';
    case Webinar = 'webinar';
}
