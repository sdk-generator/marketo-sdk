<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CreateEmailTemplateRequest extends DTO
{
    #[Required]
    public string $content;

    public string $description;

    #[Required]
    public Folder $folder;

    #[Required]
    public string $name;
}
