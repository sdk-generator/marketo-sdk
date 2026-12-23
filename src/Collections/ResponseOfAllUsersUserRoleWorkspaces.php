<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\UserRoleWorkspace;
use \TypedArray\TypedCollection;

final class ResponseOfAllUsersUserRoleWorkspaces extends TypedCollection
{
    protected UserRoleWorkspace $type;
}
