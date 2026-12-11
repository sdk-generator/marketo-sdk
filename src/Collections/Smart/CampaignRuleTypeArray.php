<?php

declare(strict_types=1);

namespace MarketoSDK\Collections\Smart;

/** @extends \TypedArray\TypedArray<\MarketoSDK\DTOs\Smart\CampaignRuleType> */
final class CampaignRuleTypeArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MarketoSDK\DTOs\Smart\CampaignRuleType::class;
}
