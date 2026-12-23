<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs\Rest\Asset\V1\Folder\ById\DeleteJson;

use \MarketoSDK\Enums\Type5;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    #[Required]
    public Type5 $type;
}
