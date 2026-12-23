<?php
declare(strict_types=1);

namespace MarketoSDK\DTO;

use \MarketoSDK\Enums\Type6;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class LandingPageDomain extends DTO
{
    #[Required]
    public string $hostname;

    #[Required]
    public Type6 $type;
}
