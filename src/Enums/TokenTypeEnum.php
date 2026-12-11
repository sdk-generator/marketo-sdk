<?php

declare(strict_types=1);

namespace MarketoSDK\Enums;

/**
 * The OAuth authentication method
 *
 * Used by:
 * - ResponseOfIdentity.Token_type
 */
enum TokenTypeEnum: string
{
    case Bearer = 'bearer';
}
