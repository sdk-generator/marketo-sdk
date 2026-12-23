<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Enums\FolderType;
use \SDKRuntime\Models\DTO;

final class DeleteTokenRequest extends DTO
{
    public FolderType $folderType;

    public string $name;

    public string $type;
}
