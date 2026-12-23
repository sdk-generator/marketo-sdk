<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Enums\{CreateTokenRequestFolderType, CreateTokenRequestType};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CreateTokenRequest extends DTO
{
    #[Required]
    public CreateTokenRequestFolderType $folderType;

    #[Required]
    public string $name;

    #[Required]
    public CreateTokenRequestType $type;

    #[Required]
    public string $value;
}
