<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{
    ResponseOfProgramMemberStatusErrors, ResponseOfProgramMemberStatusResult, ResponseOfProgramMemberStatusWarnings
};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ResponseOfProgramMemberStatus extends DTO
{
    #[Required]
    public ResponseOfProgramMemberStatusErrors $errors;

    public bool $moreResult;

    public string $nextPageToken;

    #[Required]
    public string $requestId;

    #[Required]
    public ResponseOfProgramMemberStatusResult $result;

    #[Required]
    public bool $success;

    #[Required]
    public ResponseOfProgramMemberStatusWarnings $warnings;
}
