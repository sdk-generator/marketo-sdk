<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{
    ResponseOfProgramMemberDataErrors, ResponseOfProgramMemberDataResult, ResponseOfProgramMemberDataWarnings
};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ResponseOfProgramMemberData extends DTO
{
    #[Required]
    public ResponseOfProgramMemberDataErrors $errors;

    public bool $moreResult;

    public string $nextPageToken;

    #[Required]
    public string $requestId;

    #[Required]
    public ResponseOfProgramMemberDataResult $result;

    #[Required]
    public bool $success;

    #[Required]
    public ResponseOfProgramMemberDataWarnings $warnings;
}
