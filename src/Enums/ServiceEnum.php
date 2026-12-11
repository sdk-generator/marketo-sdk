<?php

declare(strict_types=1);

namespace MarketoSDK\Enums;

/**
 * API call name
 *
 * Used by:
 * - SendSampleResponse.Service
 */
enum ServiceEnum: string
{
    case SendTestEmail = 'sendTestEmail';
}
