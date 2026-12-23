<?php
declare(strict_types=1);

namespace MarketoSDK\DTO;

use \MarketoSDK\Collections\{
    ResponseOfPushLeadToMarketoErrors, ResponseOfPushLeadToMarketoResult, ResponseOfPushLeadToMarketoWarnings
};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ResponseOfPushLeadToMarketo extends DTO
{
    #[Required]
    public ResponseOfPushLeadToMarketoErrors $errors;

    #[Required]
    public string $requestId;

    #[Required]
    public ResponseOfPushLeadToMarketoResult $result;

    #[Required]
    public bool $success;

    #[Required]
    public ResponseOfPushLeadToMarketoWarnings $warnings;
}
