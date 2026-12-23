<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\PushLeadToMarketoRequestInput;
use \SDKRuntime\Models\DTO;

final class PushLeadToMarketoRequest extends DTO
{
    public PushLeadToMarketoRequestInput $input;

    public string $lookupField;

    public string $partitionName;

    public string $programName;

    public string $programStatus;

    public string $reason;

    public string $source;
}
