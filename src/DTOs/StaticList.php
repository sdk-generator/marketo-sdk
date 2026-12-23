<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class StaticList extends DTO
{
    #[Required]
    public string $createdAt;

    public string $description;

    #[Required, Format('int32')]
    public int $id;

    #[Required]
    public string $name;

    public string $programName;

    #[Required]
    public string $updatedAt;

    public string $workspaceName;
}
