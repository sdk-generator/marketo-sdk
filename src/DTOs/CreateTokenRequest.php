<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Enums\{FolderType, Type4};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CreateTokenRequest extends DTO
{
    #[Required]
    public FolderType $folderType;

    #[Required]
    public string $name;

    #[Required]
    public Type4 $type;

    #[Required]
    public string $value;
}
