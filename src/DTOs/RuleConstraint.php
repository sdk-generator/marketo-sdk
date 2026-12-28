<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class RuleConstraint extends DTO
{
    public string $dataType;

    public bool $dbAttrib;

    public string $dbAttribId;

    public string $dbObject;

    #[Format('int32')]
    public int $id;

    public string $name;

    public string $operator;

    public bool $primary;

    public string $type;
}
