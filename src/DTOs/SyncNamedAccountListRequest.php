<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\SyncNamedAccountListRequestInput;
use \MarketoSDK\Enums\SyncNamedAccountListRequestAction;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class SyncNamedAccountListRequest extends DTO
{
    public SyncNamedAccountListRequestAction $action;

    public string $dedupeBy;

    #[Required]
    public SyncNamedAccountListRequestInput $input;
}
