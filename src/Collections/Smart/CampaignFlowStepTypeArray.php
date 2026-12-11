<?php

declare(strict_types=1);

namespace MarketoSDK\Collections\Smart;

/** @extends \TypedArray\TypedArray<\MarketoSDK\DTOs\Smart\CampaignFlowStepType> */
final class CampaignFlowStepTypeArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MarketoSDK\DTOs\Smart\CampaignFlowStepType::class;
}
