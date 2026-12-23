<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Enums\EmailTemplateContentResponseStatus;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class EmailTemplateContentResponse extends DTO
{
    #[Required]
    public string $content;

    #[Required, Format('int32')]
    public int $id;

    #[Required]
    public EmailTemplateContentResponseStatus $status;
}
