<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs\Rest\Asset\V1\SmartCampaign\ById\FlowsJson;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    #[Required]
    public string $activityType;

    #[Required, Format('int32')]
    public int $index;
}
