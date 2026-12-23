<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTO\UserRoleWorkspaceId;
use \TypedArray\TypedCollection;

final class InviteUserRequestUserRoleWorkspaces extends TypedCollection
{
    protected UserRoleWorkspaceId $type;
}
