<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\EmailDynamicContentItem;
use \TypedArray\TypedCollection;

final class EmailDynamicContentResponseContent extends TypedCollection
{
    protected EmailDynamicContentItem $type;
}
