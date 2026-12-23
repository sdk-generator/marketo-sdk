<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Enums\FormUsedByResponseStatus;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class FormUsedByResponse extends DTO
{
    #[Required]
    public int $id;

    #[Required]
    public string $name;

    #[Required]
    public FormUsedByResponseStatus $status;

    #[Required]
    public string $type;

    #[Required]
    public string $updatedAt;
}
