<?php

declare(strict_types=1);

namespace MarketoSDK\Collections;

/** @extends \TypedArray\TypedArray<\MarketoSDK\DTOs\Company> */
final class CompanyArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MarketoSDK\DTOs\Company::class;
}
