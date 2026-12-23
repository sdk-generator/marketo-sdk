<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{
    ResponseOfProgramMemberDeleteErrors, ResponseOfProgramMemberDeleteResult, ResponseOfProgramMemberDeleteWarnings
};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ResponseOfProgramMemberDelete extends DTO
{
    #[Required]
    public ResponseOfProgramMemberDeleteErrors $errors;

    public bool $moreResult;

    public string $nextPageToken;

    #[Required]
    public string $requestId;

    #[Required]
    public ResponseOfProgramMemberDeleteResult $result;

    #[Required]
    public bool $success;

    #[Required]
    public ResponseOfProgramMemberDeleteWarnings $warnings;
}
