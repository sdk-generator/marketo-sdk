<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\ErrorArray;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class ResponseOfRole extends DTO
{
    #[Required]
    public string $createdAt;

    #[Required]
    public string $description;

    public ErrorArray $errors;

    #[Required, Format('int32')]
    public int $id;

    #[Required]
    public bool $isHidden;

    #[Required]
    public bool $isOnlyAllZones;

    #[Required]
    public string $name;

    #[Required]
    public string $type;

    #[Required]
    public string $updatedAt;
}
