<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CloneEmailRequest extends DTO
{
    public string $description;

    #[Required]
    public Folder $folder;

    #[Required]
    public string $name;

    public bool $operational;
}
