<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTO\FormResponse;
use \TypedArray\TypedCollection;

final class ResponseOfSubmitFormResult extends TypedCollection
{
    protected FormResponse $type;
}
