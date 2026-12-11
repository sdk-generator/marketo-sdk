<?php

declare(strict_types=1);

namespace MarketoSDK\Enums\Type;

/**
 * Type of redirect landing page
 *
 * Used by:
 * - RedirectFrom.Type
 */
enum RedirectFromEnum: string
{
    case LandingPageId = 'landingPageId';
    case Path = 'path';
}
