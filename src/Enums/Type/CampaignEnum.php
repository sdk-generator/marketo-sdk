<?php

declare(strict_types=1);

namespace MarketoSDK\Enums\Type;

/**
 * Type of the Smart Campaign
 *
 * Used by:
 * - Campaign.Type
 */
enum CampaignEnum: string
{
    case Batch = 'batch';
    case Trigger = 'trigger';
}
