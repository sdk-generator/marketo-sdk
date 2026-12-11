<?php

declare(strict_types=1);

namespace MarketoSDK\Collections\Smart;

/** @extends \TypedArray\TypedArray<\MarketoSDK\DTOs\Smart\CampaignFlowStepActionType> */
final class CampaignFlowStepActionTypeArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MarketoSDK\DTOs\Smart\CampaignFlowStepActionType::class;
}
