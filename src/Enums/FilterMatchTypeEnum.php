<?php

declare(strict_types=1);

namespace MarketoSDK\Enums;

/**
 * Smart list filter match type (rule logic)
 *
 * Used by:
 * - SmartListRules.FilterMatchType
 * - Rest.Asset.V1.SmartList.ById.FilterLogicJson.Post.MatchType
 */
enum FilterMatchTypeEnum: string
{
    case All = 'all';
    case Any = 'any';
    case Custom = 'custom';
}
