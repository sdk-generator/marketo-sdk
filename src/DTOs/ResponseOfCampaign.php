<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{ResponseOfCampaignErrors, ResponseOfCampaignResult, ResponseOfCampaignWarnings};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ResponseOfCampaign extends DTO
{
    #[Required]
    public ResponseOfCampaignErrors $errors;

    public string $nextPageToken;

    #[Required]
    public string $requestId;

    #[Required]
    public ResponseOfCampaignResult $result;

    #[Required]
    public bool $success;

    #[Required]
    public ResponseOfCampaignWarnings $warnings;
}
