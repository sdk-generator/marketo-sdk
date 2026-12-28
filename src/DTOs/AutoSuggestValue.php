<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class AutoSuggestValue extends DTO
{
    public string $displayName;

    #[Required, Format('int32')]
    public int $id;

    public string $name;

    public string $workspace;

    #[Format('int32')]
    public int $workspaceId;
}
