<?php

declare(strict_types=1);

namespace MarketoSDK\Collections\Lp\Form;

/** @extends \TypedArray\TypedArray<\MarketoSDK\DTOs\Lp\Form\Response> */
final class ResponseArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MarketoSDK\DTOs\Lp\Form\Response::class;
}
