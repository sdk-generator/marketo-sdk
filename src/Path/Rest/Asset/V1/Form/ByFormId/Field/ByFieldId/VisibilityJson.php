<?php
declare(strict_types=1);

namespace MarketoSDK\Path\Rest\Asset\V1\Form\ByFormId\Field\ByFieldId;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Request\UriParams;

final class VisibilityJson extends UriParams
{
    public string $fieldId;

    #[Format('int32')]
    public int $formId;
}
