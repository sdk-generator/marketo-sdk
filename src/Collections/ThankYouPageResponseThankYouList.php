<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTO\FormThankYouPageDTO;
use \TypedArray\TypedCollection;

final class ThankYouPageResponseThankYouList extends TypedCollection
{
    protected FormThankYouPageDTO $type;
}
