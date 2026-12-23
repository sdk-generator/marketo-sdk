<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs\Rest\Asset\V1\Folder\ById\DeleteJson;

use \MarketoSDK\Enums\Rest\Asset\V1\Folder\ById\DeleteJson\PostType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    #[Required]
    public PostType $type;
}
