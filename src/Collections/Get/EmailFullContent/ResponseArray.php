<?php

declare(strict_types=1);

namespace MarketoSDK\Collections\Get\EmailFullContent;

/** @extends \TypedArray\TypedArray<\MarketoSDK\DTOs\Get\EmailFullContent\Response> */
final class ResponseArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MarketoSDK\DTOs\Get\EmailFullContent\Response::class;
}
