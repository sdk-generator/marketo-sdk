<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\SyncSalesPersonRequestInput;
use \MarketoSDK\Enums\SyncSalesPersonRequestAction;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class SyncSalesPersonRequest extends DTO
{
    public SyncSalesPersonRequestAction $action;

    public string $dedupeBy;

    #[Required]
    public SyncSalesPersonRequestInput $input;
}
