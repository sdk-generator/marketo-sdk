<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\SalesPersonArray;
use \MarketoSDK\Enums\SyncCompanyRequestAction;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class SyncSalesPersonRequest extends DTO
{
    public SyncCompanyRequestAction $action;

    public string $dedupeBy;

    #[Required]
    public SalesPersonArray $input;
}
