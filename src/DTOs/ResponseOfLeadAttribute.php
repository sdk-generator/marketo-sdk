<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{
    ResponseOfLeadAttributeErrors, ResponseOfLeadAttributeResult, ResponseOfLeadAttributeWarnings
};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ResponseOfLeadAttribute extends DTO
{
    #[Required]
    public ResponseOfLeadAttributeErrors $errors;

    public bool $moreResult;

    public string $nextPageToken;

    #[Required]
    public string $requestId;

    #[Required]
    public ResponseOfLeadAttributeResult $result;

    #[Required]
    public bool $success;

    #[Required]
    public ResponseOfLeadAttributeWarnings $warnings;
}
