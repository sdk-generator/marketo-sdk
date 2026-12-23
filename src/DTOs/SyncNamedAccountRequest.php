<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\SyncNamedAccountRequestInput;
use \MarketoSDK\Enums\SyncNamedAccountRequestAction;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class SyncNamedAccountRequest extends DTO
{
    public SyncNamedAccountRequestAction $action;

    public string $dedupeBy;

    #[Required]
    public SyncNamedAccountRequestInput $input;
}
