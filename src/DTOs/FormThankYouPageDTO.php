<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \stdClass;
use \MarketoSDK\Collections\Strings;
use \SDKRuntime\Models\DTO;

final class FormThankYouPageDTO extends DTO
{
    public bool $default;

    public string $followupType;

    public stdClass $followupValue;

    public string $operator;

    public string $subjectField;

    public Strings $values;
}
