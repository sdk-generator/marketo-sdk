<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Enums\CreateLpTemplateRequestTemplateType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class LpTemplateResponse extends DTO
{
    public string $createdAt;

    public string $description;

    #[Required]
    public bool $enableMunchkin;

    #[Required]
    public Folder $folder;

    public int $id;

    public string $name;

    #[Required]
    public string $status;

    #[Required]
    public CreateLpTemplateRequestTemplateType $templateType;

    public string $updatedAt;

    public string $url;

    public string $workspace;
}
