<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\UserRoleWorkspaceId;
use \TypedArray\TypedCollection;

final class AddRolesRequestInput extends TypedCollection
{
    protected UserRoleWorkspaceId $type;
}
