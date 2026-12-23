<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \stdClass;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class LandingPageVariableResponse extends DTO
{
    #[Required]
    public string $id;

    public string $type;

    public stdClass $value;
}
