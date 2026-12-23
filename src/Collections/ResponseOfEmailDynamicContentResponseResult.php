<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTO\EmailDynamicContentResponse;
use \TypedArray\TypedCollection;

final class ResponseOfEmailDynamicContentResponseResult extends TypedCollection
{
    protected EmailDynamicContentResponse $type;
}
