<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{
    ResponseOfChangeLeadProgramStatusOutputDataErrors, ResponseOfChangeLeadProgramStatusOutputDataResult,
    ResponseOfChangeLeadProgramStatusOutputDataWarnings
};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ResponseOfChangeLeadProgramStatusOutputData extends DTO
{
    #[Required]
    public ResponseOfChangeLeadProgramStatusOutputDataErrors $errors;

    public bool $moreResult;

    public string $nextPageToken;

    #[Required]
    public string $requestId;

    #[Required]
    public ResponseOfChangeLeadProgramStatusOutputDataResult $result;

    #[Required]
    public bool $success;

    #[Required]
    public ResponseOfChangeLeadProgramStatusOutputDataWarnings $warnings;
}
