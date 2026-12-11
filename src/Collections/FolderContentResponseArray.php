<?php

declare(strict_types=1);

namespace MarketoSDK\Collections;

/** @extends \TypedArray\TypedArray<\MarketoSDK\DTOs\FolderContentResponse> */
final class FolderContentResponseArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MarketoSDK\DTOs\FolderContentResponse::class;
}
