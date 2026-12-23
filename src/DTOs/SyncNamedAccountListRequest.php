<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\SyncNamedAccountListRequestInput;
use \MarketoSDK\Enums\Action4;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class SyncNamedAccountListRequest extends DTO
{
    public Action4 $action;

    public string $dedupeBy;

    #[Required]
    public SyncNamedAccountListRequestInput $input;
}
