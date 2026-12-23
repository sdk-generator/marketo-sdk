<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\SyncLeadRequestInput;
use \MarketoSDK\Enums\SyncLeadRequestAction;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class SyncLeadRequest extends DTO
{
    public SyncLeadRequestAction $action;

    public bool $asyncProcessing;

    #[Required]
    public SyncLeadRequestInput $input;

    public string $lookupField;

    public string $partitionName;
}
