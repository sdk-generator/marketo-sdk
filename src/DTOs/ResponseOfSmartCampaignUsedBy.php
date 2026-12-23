<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{ResponseOfSmartCampaignUsedByErrors, ResponseOfSmartCampaignUsedByResult, Strings};
use \SDKRuntime\Models\DTO;

final class ResponseOfSmartCampaignUsedBy extends DTO
{
    public ResponseOfSmartCampaignUsedByErrors $errors;

    public string $requestId;

    public ResponseOfSmartCampaignUsedByResult $result;

    public bool $success;

    public Strings $warnings;
}
