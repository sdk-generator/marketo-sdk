<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class EmailAppDataDTO extends DTO
{
    public string $editorType;

    public string $folderId;

    public string $programId;

    public string $workspaceId;
}
