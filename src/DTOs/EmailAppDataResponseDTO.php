<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class EmailAppDataResponseDTO extends DTO
{
    public string $editorType;

    public string $folderId;

    public string $programId;

    public string $programName;

    public string $programType;

    public string $workspaceId;
}
