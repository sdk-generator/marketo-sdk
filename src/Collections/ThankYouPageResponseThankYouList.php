<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\FormThankYouPageDTO;
use \TypedArray\TypedCollection;

final class ThankYouPageResponseThankYouList extends TypedCollection
{
    protected FormThankYouPageDTO $type;
}
