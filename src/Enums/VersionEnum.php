<?php

declare(strict_types=1);

namespace MarketoSDK\Enums;

/**
 * The type version of the email
 *
 * Used by:
 * - EmailResponse.Version
 * - EmailTemplateResponse.Version
 */
enum VersionEnum: int
{
    case Value1 = 1;
    case Value2 = 2;
}
