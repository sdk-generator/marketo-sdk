<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Form extends DTO
{
    public string $cookie;

    #[Required]
    public LeadFormFields $leadFormFields;

    public VisitorData $visitorData;
}
