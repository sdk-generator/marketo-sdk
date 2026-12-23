<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTO\EmailTemplateDetailDTO;
use \TypedArray\TypedCollection;

final class EmailTemplateNewResponseResult extends TypedCollection
{
    protected EmailTemplateDetailDTO $type;
}
