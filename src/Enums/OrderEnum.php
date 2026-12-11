<?php

declare(strict_types=1);

namespace MarketoSDK\Enums;

/**
 * Used by:
 * - Rest.Asset.V1.SmartCampaign.ById.UsedByJson.Get.Query.Order
 */
enum OrderEnum: string
{
    case Asc = 'asc';
    case Desc = 'desc';
}
