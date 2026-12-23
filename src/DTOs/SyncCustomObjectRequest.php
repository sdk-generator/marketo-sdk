<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\SyncCustomObjectRequestInput;
use \MarketoSDK\Enums\SyncCustomObjectRequestAction;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class SyncCustomObjectRequest extends DTO
{
    public SyncCustomObjectRequestAction $action;

    public string $dedupeBy;

    #[Required]
    public SyncCustomObjectRequestInput $input;
}
