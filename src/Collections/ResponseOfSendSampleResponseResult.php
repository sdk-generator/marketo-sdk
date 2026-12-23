<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\SendSampleResponse;
use \TypedArray\TypedCollection;

final class ResponseOfSendSampleResponseResult extends TypedCollection
{
    protected SendSampleResponse $type;
}
