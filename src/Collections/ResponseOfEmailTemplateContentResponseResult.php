<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTO\EmailTemplateContentResponse;
use \TypedArray\TypedCollection;

final class ResponseOfEmailTemplateContentResponseResult extends TypedCollection
{
    protected EmailTemplateContentResponse $type;
}
