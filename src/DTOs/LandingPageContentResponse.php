<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \stdClass;
use \MarketoSDK\Enums\{LandingPageContentResponseFollowupType, LandingPageContentResponseType};
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class LandingPageContentResponse extends DTO
{
    public stdClass $content;

    public LandingPageContentResponseFollowupType $followupType;

    public string $followupValue;

    public JsonNode $formattingOptions;

    #[Required]
    public stdClass $id;

    #[Format('int32')]
    public int $index;

    #[Required]
    public LandingPageContentResponseType $type;
}
