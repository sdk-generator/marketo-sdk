<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{ErrorArray, StaticListArray, WarningArray};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ResponseOfStaticList extends DTO
{
    #[Required]
    public ErrorArray $errors;

    public string $nextPageToken;

    #[Required]
    public string $requestId;

    #[Required]
    public StaticListArray $result;

    #[Required]
    public bool $success;

    #[Required]
    public WarningArray $warnings;
}
