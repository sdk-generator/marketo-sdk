<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{ChangeLeadProgramStatusOutputDataArray, ErrorArray, WarningArray};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ResponseOfChangeLeadProgramStatusOutputData extends DTO
{
    #[Required]
    public ErrorArray $errors;

    public bool $moreResult;

    public string $nextPageToken;

    #[Required]
    public string $requestId;

    #[Required]
    public ChangeLeadProgramStatusOutputDataArray $result;

    #[Required]
    public bool $success;

    #[Required]
    public WarningArray $warnings;
}
