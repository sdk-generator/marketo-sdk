<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\ThankYouPageRequestArray;
use \SDKRuntime\Models\DTO;

final class UpdateThankYouPageRequest extends DTO
{
    public ThankYouPageRequestArray $thankyou;
}
