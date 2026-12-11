<?php

declare(strict_types=1);

namespace MarketoSDK\Enums\Type;

/**
 * Type of the smart campaign. Batch: has at least one filter and no triggers. Trigger: has at least one trigger. Default: has no smart list rules
 *
 * Used by:
 * - SmartCampaignResponse.Type
 * - SmartCampaignResponseWithFlow.Type
 */
enum CampaignResponseEnum: string
{
    case Batch = 'batch';
    case Default_ = 'default';
    case Trigger = 'trigger';
}
