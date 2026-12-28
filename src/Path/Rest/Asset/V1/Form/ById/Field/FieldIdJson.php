<?php
declare(strict_types=1);

namespace MarketoSDK\Path\Rest\Asset\V1\Form\ById\Field;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Request\UriParams;

final class FieldIdJson extends UriParams
{
    public string $fieldId;

    #[Format('int32')]
    public int $id;
}
