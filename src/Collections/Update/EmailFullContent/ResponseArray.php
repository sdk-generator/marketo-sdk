<?php

declare(strict_types=1);

namespace MarketoSDK\Collections\Update\EmailFullContent;

/** @extends \TypedArray\TypedArray<\MarketoSDK\DTOs\Update\EmailFullContent\Response> */
final class ResponseArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MarketoSDK\DTOs\Update\EmailFullContent\Response::class;
}
