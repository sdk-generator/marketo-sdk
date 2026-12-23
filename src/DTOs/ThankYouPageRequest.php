<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\Strings;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ThankYouPageRequest extends DTO
{
    public bool $default;

    #[Required]
    public string $followupType;

    #[Required]
    public string $followupValue;

    #[Required]
    public string $operator;

    #[Required]
    public string $subjectField;

    #[Required]
    public Strings $values;
}
