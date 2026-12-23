<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\NamedAccountReasons;
use \MarketoSDK\Enums\NamedAccountStatus;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class NamedAccount extends DTO
{
    #[Required]
    public string $marketoGUID;

    public NamedAccountReasons $reasons;

    #[Required, Format('int32')]
    public int $seq;

    public NamedAccountStatus $status;
}
