<?php

declare(strict_types=1);

namespace MarketoSDK\Enums;

/**
 * Used by:
 * - Rest.Asset.V1.SmartCampaign.ById.UsedByJson.Get.Query.SortByColumn
 */
enum SortByColumnEnum: string
{
    case Name = 'name';
    case UpdatedAt = 'updatedAt';
    case UpdatedAt2 = 'updated_at';
}
