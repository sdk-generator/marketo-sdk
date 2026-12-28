<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Enums\LandingPageDomainType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class LandingPageDomain extends DTO
{
    #[Required]
    public string $hostname;

    #[Required]
    public LandingPageDomainType $type;
}
