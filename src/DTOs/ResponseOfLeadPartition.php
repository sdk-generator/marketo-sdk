<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{
    ResponseOfLeadPartitionErrors, ResponseOfLeadPartitionResult, ResponseOfLeadPartitionWarnings
};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ResponseOfLeadPartition extends DTO
{
    #[Required]
    public ResponseOfLeadPartitionErrors $errors;

    public bool $moreResult;

    public string $nextPageToken;

    #[Required]
    public string $requestId;

    #[Required]
    public ResponseOfLeadPartitionResult $result;

    #[Required]
    public bool $success;

    #[Required]
    public ResponseOfLeadPartitionWarnings $warnings;
}
