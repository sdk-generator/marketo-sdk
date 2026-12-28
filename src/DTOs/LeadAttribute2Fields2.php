<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class LeadAttribute2Fields2 extends DTO
{
    #[Required]
    public bool $crmManaged;

    #[Required]
    public string $dataType;

    #[Required]
    public string $displayName;

    public int $length;

    #[Required]
    public string $name;

    #[Required]
    public bool $updateable;
}
