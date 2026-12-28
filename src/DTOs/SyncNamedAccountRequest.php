<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\NamedAccountArray;
use \MarketoSDK\Enums\SyncCompanyRequestAction;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class SyncNamedAccountRequest extends DTO
{
    public SyncCompanyRequestAction $action;

    public string $dedupeBy;

    #[Required]
    public NamedAccountArray $input;
}
