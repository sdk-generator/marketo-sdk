<?php
declare(strict_types=1);

namespace MarketoSDK\Path\Rest\Asset\V1\Form\ById\Field\ByFieldId;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Request\UriParams;

final class DeleteJson extends UriParams
{
    public string $fieldId;

    #[Format('int32')]
    public int $id;
}
