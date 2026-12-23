<?php
declare(strict_types=1);

namespace MarketoSDK\DTO;

use \stdClass;
use \MarketoSDK\Enums\{FollowupType, Type5};
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class LandingPageContentResponse extends DTO
{
    public stdClass $content;

    public FollowupType $followupType;

    public string $followupValue;

    public JsonNode $formattingOptions;

    #[Required]
    public stdClass $id;

    #[Format('int32')]
    public int $index;

    #[Required]
    public Type5 $type;
}
