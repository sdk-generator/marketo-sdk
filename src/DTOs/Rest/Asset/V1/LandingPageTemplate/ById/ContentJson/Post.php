<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs\Rest\Asset\V1\LandingPageTemplate\ById\ContentJson;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    #[Required]
    public string $content;
}
