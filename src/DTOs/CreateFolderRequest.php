<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CreateFolderRequest extends DTO
{
    public string $description;

    #[Required]
    public string $name;

    #[Required]
    public Folder $parent;
}
