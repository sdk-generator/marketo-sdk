<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\FieldsMetaDataResponse;
use \TypedArray\TypedCollection;

final class ResponseOfFieldsMetaDataResponseResult extends TypedCollection
{
    protected FieldsMetaDataResponse $type;
}
