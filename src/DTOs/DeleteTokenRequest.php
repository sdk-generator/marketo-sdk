<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Enums\CreateTokenRequestFolderType;
use \SDKRuntime\Models\DTO;

final class DeleteTokenRequest extends DTO
{
    public CreateTokenRequestFolderType $folderType;

    public string $name;

    public string $type;
}
