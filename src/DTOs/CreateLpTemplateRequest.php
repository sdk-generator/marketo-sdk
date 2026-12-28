<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Enums\CreateLpTemplateRequestTemplateType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CreateLpTemplateRequest extends DTO
{
    public string $description;

    public bool $enableMunchkin;

    #[Required]
    public Folder $folder;

    #[Required]
    public string $name;

    public CreateLpTemplateRequestTemplateType $templateType;
}
