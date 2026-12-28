<?php
declare(strict_types=1);

namespace MarketoSDK\Path\Rest\Asset\V1\Form\ById\FieldSet\ByFieldSetId\Field\ByFieldId;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Request\UriParams;

final class DeleteJson extends UriParams
{
    public string $fieldId;

    public string $fieldSetId;

    #[Format('int32')]
    public int $id;
}
