<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{
    ResponseOfProgramMemberErrors, ResponseOfProgramMemberResult, ResponseOfProgramMemberWarnings
};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ResponseOfProgramMember extends DTO
{
    #[Required]
    public ResponseOfProgramMemberErrors $errors;

    public bool $moreResult;

    public string $nextPageToken;

    #[Required]
    public string $requestId;

    #[Required]
    public ResponseOfProgramMemberResult $result;

    #[Required]
    public bool $success;

    #[Required]
    public ResponseOfProgramMemberWarnings $warnings;
}
