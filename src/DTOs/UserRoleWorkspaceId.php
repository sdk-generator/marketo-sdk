<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class UserRoleWorkspaceId extends DTO
{
    #[Required, Format('int32')]
    public int $accessRoleId;

    #[Required, Format('int32')]
    public int $workspaceId;
}
