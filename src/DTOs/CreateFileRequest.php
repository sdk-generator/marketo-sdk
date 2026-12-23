<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CreateFileRequest extends DTO
{
    public string $description;

    #[Required]
    public string $file;

    #[Required]
    public Folder $folder;

    public bool $insertOnly;

    #[Required]
    public string $name;
}
