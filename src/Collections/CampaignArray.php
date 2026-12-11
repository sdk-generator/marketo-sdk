<?php

declare(strict_types=1);

namespace MarketoSDK\Collections;

/** @extends \TypedArray\TypedArray<\MarketoSDK\DTOs\Campaign> */
final class CampaignArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MarketoSDK\DTOs\Campaign::class;
}
