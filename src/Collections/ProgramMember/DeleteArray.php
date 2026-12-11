<?php

declare(strict_types=1);

namespace MarketoSDK\Collections\ProgramMember;

/** @extends \TypedArray\TypedArray<\MarketoSDK\DTOs\ProgramMember\Delete> */
final class DeleteArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MarketoSDK\DTOs\ProgramMember\Delete::class;
}
