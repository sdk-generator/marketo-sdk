<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Enums\Action;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class StateTransitionRequest extends DTO
{
    #[Required]
    public Action $action;

    #[Required]
    public string $contentId;
}
