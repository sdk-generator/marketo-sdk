<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Enums\SyncCompanyRequestAction;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class SyncCustomObjectTypeRequest extends DTO
{
    public SyncCompanyRequestAction $action;

    #[Required]
    public string $apiName;

    public string $description;

    #[Required]
    public string $displayName;

    public string $pluralName;

    public bool $showInLeadDetail;
}
