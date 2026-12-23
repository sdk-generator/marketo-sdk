<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Enums\DeleteTokenRequestFolderType;
use \SDKRuntime\Models\DTO;

final class DeleteTokenRequest extends DTO
{
    public DeleteTokenRequestFolderType $folderType;

    public string $name;

    public string $type;
}
