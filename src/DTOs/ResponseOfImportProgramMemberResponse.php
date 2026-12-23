<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{
    ResponseOfImportProgramMemberResponseErrors, ResponseOfImportProgramMemberResponseResult,
    ResponseOfImportProgramMemberResponseWarnings
};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ResponseOfImportProgramMemberResponse extends DTO
{
    #[Required]
    public ResponseOfImportProgramMemberResponseErrors $errors;

    #[Required]
    public string $requestId;

    #[Required]
    public ResponseOfImportProgramMemberResponseResult $result;

    #[Required]
    public bool $success;

    #[Required]
    public ResponseOfImportProgramMemberResponseWarnings $warnings;
}
