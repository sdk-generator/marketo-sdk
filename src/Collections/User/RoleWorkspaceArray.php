<?php

declare(strict_types=1);

namespace MarketoSDK\Collections\User;

/** @extends \TypedArray\TypedArray<\MarketoSDK\DTOs\User\RoleWorkspace> */
final class RoleWorkspaceArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MarketoSDK\DTOs\User\RoleWorkspace::class;
}
