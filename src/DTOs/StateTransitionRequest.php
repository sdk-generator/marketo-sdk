<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Enums\StateTransitionRequestAction;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class StateTransitionRequest extends DTO
{
    #[Required]
    public StateTransitionRequestAction $action;

    #[Required]
    public string $contentId;
}
