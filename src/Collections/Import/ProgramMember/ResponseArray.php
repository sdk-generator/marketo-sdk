<?php

declare(strict_types=1);

namespace MarketoSDK\Collections\Import\ProgramMember;

/** @extends \TypedArray\TypedArray<\MarketoSDK\DTOs\Import\ProgramMember\Response> */
final class ResponseArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MarketoSDK\DTOs\Import\ProgramMember\Response::class;
}
