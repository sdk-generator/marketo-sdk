<?php

declare(strict_types=1);

namespace MarketoSDK\Collections\Form;

/** @extends \TypedArray\TypedArray<\MarketoSDK\DTOs\Form\ThankYouPageDTO> */
final class ThankYouPageArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MarketoSDK\DTOs\Form\ThankYouPageDTO::class;
}
