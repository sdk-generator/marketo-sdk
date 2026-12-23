<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class SmartListResponseWithRules extends DTO
{
    #[Required]
    public string $createdAt;

    #[Required]
    public string $description;

    #[Required]
    public Folder $folder;

    #[Required]
    public int $id;

    #[Required]
    public string $name;

    public SmartListRules $rules;

    #[Required]
    public string $updatedAt;

    #[Required]
    public string $url;

    #[Required]
    public string $workspace;
}
