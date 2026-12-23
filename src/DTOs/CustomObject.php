<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\CustomObjectReasons;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class CustomObject extends DTO
{
    #[Required]
    public string $marketoGUID;

    public CustomObjectReasons $reasons;

    #[Required, Format('int32')]
    public int $seq;
}
