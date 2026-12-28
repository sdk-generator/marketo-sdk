<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Enums\JsonNodeNodeType;
use \SDKRuntime\Models\DTO;

final class JsonNode extends DTO
{
    public bool $array;

    public bool $bigDecimal;

    public bool $bigInteger;

    public bool $binary;

    public bool $boolean;

    public bool $containerNode;

    public bool $double;

    public bool $float;

    public bool $floatingPointNumber;

    public bool $int;

    public bool $integralNumber;

    public bool $long;

    public bool $missingNode;

    public JsonNodeNodeType $nodeType;

    public bool $null;

    public bool $number;

    public bool $object;

    public bool $pojo;

    public bool $short;

    public bool $textual;

    public bool $valueNode;
}
