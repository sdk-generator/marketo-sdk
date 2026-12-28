<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\EmailTemplateContentDTO;
use \TypedArray\TypedCollection;

final class EmailTemplateContentDTOArray extends TypedCollection
{
    protected EmailTemplateContentDTO $type;
}
