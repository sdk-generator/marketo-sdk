<?php

declare(strict_types=1);

namespace MarketoSDK\Enums\Type;

/**
 * Type of redirect landing page
 *
 * Used by:
 * - RedirectTo.Type
 */
enum RedirectToEnum: string
{
    case LandingPageId = 'landingPageId';
    case Url = 'url';
}
