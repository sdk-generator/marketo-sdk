<?php
declare(strict_types=1);

namespace MarketoSDK\Path;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Request\UriParams;

final class FieldIdFormIdPath extends UriParams
{
    #[Required]
    public string $fieldId;

    #[Required, Format('int32')]
    public int $formId;
}
