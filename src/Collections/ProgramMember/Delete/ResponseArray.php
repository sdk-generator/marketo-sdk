<?php

declare(strict_types=1);

namespace MarketoSDK\Collections\ProgramMember\Delete;

/** @extends \TypedArray\TypedArray<\MarketoSDK\DTOs\ProgramMember\Delete\Response> */
final class ResponseArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MarketoSDK\DTOs\ProgramMember\Delete\Response::class;
}
