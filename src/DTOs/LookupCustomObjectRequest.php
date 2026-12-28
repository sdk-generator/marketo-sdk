<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{CustomObjectArray, Strings};
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class LookupCustomObjectRequest extends DTO
{
    #[Format('int32')]
    public int $batchSize;

    public Strings $fields;

    public string $filterType;

    #[Required]
    public CustomObjectArray $input;

    public string $nextPageToken;
}
