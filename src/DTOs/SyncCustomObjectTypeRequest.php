<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Enums\SyncCustomObjectTypeRequestAction;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class SyncCustomObjectTypeRequest extends DTO
{
    public SyncCustomObjectTypeRequestAction $action;

    #[Required]
    public string $apiName;

    public string $description;

    #[Required]
    public string $displayName;

    public string $pluralName;

    public bool $showInLeadDetail;
}
