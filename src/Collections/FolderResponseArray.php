<?php

declare(strict_types=1);

namespace MarketoSDK\Collections;

/** @extends \TypedArray\TypedArray<\MarketoSDK\DTOs\FolderResponse> */
final class FolderResponseArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MarketoSDK\DTOs\FolderResponse::class;
}
