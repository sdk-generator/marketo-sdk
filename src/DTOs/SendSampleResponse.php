<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;

final class SendSampleResponse extends DTO
{
    #[Required]
    public bool $result;

    #[Wire('service')]
    public const string SERVICE = 'sendTestEmail';
}
