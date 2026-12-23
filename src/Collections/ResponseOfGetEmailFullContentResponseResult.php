<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTO\GetEmailFullContentResponse;
use \TypedArray\TypedCollection;

final class ResponseOfGetEmailFullContentResponseResult extends TypedCollection
{
    protected GetEmailFullContentResponse $type;
}
