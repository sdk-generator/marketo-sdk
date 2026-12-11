<?php

declare(strict_types=1);

namespace MarketoSDK\Bodies\Form\Rest\Asset\V1\SmartList\ById\FilterLogicJson;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    public const array REQUIRED_FIELDS = [
        'matchType',
    ];

    /**
     * Custom logic expression, for example '1 and (2 or 3)'. Required when matchType is custom
     */
    public string $customRuleLogic;
    /**
     * How rules are combined
     */
    public \MarketoSDK\Enums\FilterMatchTypeEnum $matchType;
}
