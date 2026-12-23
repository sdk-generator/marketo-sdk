<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\UserRoleWorkspace;
use \TypedArray\TypedCollection;

final class ResponseOfUserUserRoleWorkspaces extends TypedCollection
{
    protected UserRoleWorkspace $type;
}
