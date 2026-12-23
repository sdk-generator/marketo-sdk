<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{
    ResponseOfProgramMemberAttributesErrors, ResponseOfProgramMemberAttributesResult,
    ResponseOfProgramMemberAttributesWarnings
};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ResponseOfProgramMemberAttributes extends DTO
{
    #[Required]
    public ResponseOfProgramMemberAttributesErrors $errors;

    public bool $moreResult;

    public string $nextPageToken;

    #[Required]
    public string $requestId;

    #[Required]
    public ResponseOfProgramMemberAttributesResult $result;

    #[Required]
    public bool $success;

    #[Required]
    public ResponseOfProgramMemberAttributesWarnings $warnings;
}
