<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Enums\EmailTemplateUsedByResponseStatus;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class EmailTemplateUsedByResponse extends DTO
{
    #[Required]
    public int $id;

    #[Required]
    public string $name;

    #[Required]
    public EmailTemplateUsedByResponseStatus $status;

    #[Required]
    public string $type;

    #[Required]
    public string $updatedAt;
}
