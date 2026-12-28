<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\CustomActivityTypeAttributeArray;
use \SDKRuntime\Models\DTO;

final class CustomActivityTypeAttributeRequest extends DTO
{
    public CustomActivityTypeAttributeArray $attributes;
}
