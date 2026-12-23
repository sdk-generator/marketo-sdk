<?php
declare(strict_types=1);

namespace MarketoSDK\DTO;

use \MarketoSDK\Collections\{ResponseOfSmartCampaignResponseErrors, ResponseOfSmartCampaignResponseResult, Strings};
use \SDKRuntime\Models\DTO;

final class ResponseOfSmartCampaignResponse extends DTO
{
    public ResponseOfSmartCampaignResponseErrors $errors;

    public string $requestId;

    public ResponseOfSmartCampaignResponseResult $result;

    public bool $success;

    public Strings $warnings;
}
