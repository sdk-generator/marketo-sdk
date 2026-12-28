<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\CustomActivityArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CustomActivityRequest extends DTO
{
    #[Required]
    public CustomActivityArray $input;
}
