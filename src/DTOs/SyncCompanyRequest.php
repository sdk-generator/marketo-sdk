<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\CompanyArray;
use \MarketoSDK\Enums\SyncCompanyRequestAction;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class SyncCompanyRequest extends DTO
{
    public SyncCompanyRequestAction $action;

    public string $dedupeBy;

    #[Required]
    public CompanyArray $input;
}
