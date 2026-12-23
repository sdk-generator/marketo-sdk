<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Enums\UpdateFolderRequestType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class UpdateFolderRequest extends DTO
{
    public string $description;

    public bool $isArchive;

    public string $name;

    #[Required]
    public UpdateFolderRequestType $type;
}
