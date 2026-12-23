<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{
    ResponseOfListOperationOutputDataErrors, ResponseOfListOperationOutputDataResult,
    ResponseOfListOperationOutputDataWarnings
};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ResponseOfListOperationOutputData extends DTO
{
    #[Required]
    public ResponseOfListOperationOutputDataErrors $errors;

    public bool $moreResult;

    public string $nextPageToken;

    #[Required]
    public string $requestId;

    #[Required]
    public ResponseOfListOperationOutputDataResult $result;

    #[Required]
    public bool $success;

    #[Required]
    public ResponseOfListOperationOutputDataWarnings $warnings;
}
