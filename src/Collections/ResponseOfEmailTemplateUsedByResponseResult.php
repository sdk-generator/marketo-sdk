<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\EmailTemplateUsedByResponse;
use \TypedArray\TypedCollection;

final class ResponseOfEmailTemplateUsedByResponseResult extends TypedCollection
{
    protected EmailTemplateUsedByResponse $type;
}
