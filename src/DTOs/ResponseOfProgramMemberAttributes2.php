<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{
    ResponseOfProgramMemberAttributes2Errors, ResponseOfProgramMemberAttributes2Result,
    ResponseOfProgramMemberAttributes2Warnings
};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ResponseOfProgramMemberAttributes2 extends DTO
{
    #[Required]
    public ResponseOfProgramMemberAttributes2Errors $errors;

    public bool $moreResult;

    public string $nextPageToken;

    #[Required]
    public string $requestId;

    #[Required]
    public ResponseOfProgramMemberAttributes2Result $result;

    #[Required]
    public bool $success;

    #[Required]
    public ResponseOfProgramMemberAttributes2Warnings $warnings;
}
