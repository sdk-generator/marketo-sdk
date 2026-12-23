<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{
    ResponseOfCustomActivityErrors, ResponseOfCustomActivityResult, ResponseOfCustomActivityWarnings
};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ResponseOfCustomActivity extends DTO
{
    #[Required]
    public ResponseOfCustomActivityErrors $errors;

    public bool $moreResult;

    public string $nextPageToken;

    #[Required]
    public string $requestId;

    #[Required]
    public ResponseOfCustomActivityResult $result;

    #[Required]
    public bool $success;

    #[Required]
    public ResponseOfCustomActivityWarnings $warnings;
}
