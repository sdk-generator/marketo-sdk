<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class SendSampleEmailRequest extends DTO
{
    #[Required]
    public string $emailAddress;

    public string $leadId;

    public bool $textOnly;
}
