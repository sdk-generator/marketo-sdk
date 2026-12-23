<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\EmailTemplateResponse;
use \TypedArray\TypedCollection;

final class ResponseOfEmailTemplateResponseResult extends TypedCollection
{
    protected EmailTemplateResponse $type;
}
