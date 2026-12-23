<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class AppDataDTO extends DTO
{
    public string $editorType;

    public string $folderId;

    public string $workspaceId;
}
