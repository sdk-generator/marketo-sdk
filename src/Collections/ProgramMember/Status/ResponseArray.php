<?php

declare(strict_types=1);

namespace MarketoSDK\Collections\ProgramMember\Status;

/** @extends \TypedArray\TypedArray<\MarketoSDK\DTOs\ProgramMember\Status\Response> */
final class ResponseArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MarketoSDK\DTOs\ProgramMember\Status\Response::class;
}
