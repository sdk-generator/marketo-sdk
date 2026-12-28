<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Enums\EmailTemplateContentResponseStatus;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class EmailTemplateUsedByResponse extends DTO
{
    #[Required]
    public int $id;

    #[Required]
    public string $name;

    #[Required]
    public EmailTemplateContentResponseStatus $status;

    #[Required]
    public string $type;

    #[Required]
    public string $updatedAt;
}
