<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\UpdateThankYouPageRequestThankyou;
use \SDKRuntime\Models\DTO;

final class UpdateThankYouPageRequest extends DTO
{
    public UpdateThankYouPageRequestThankyou $thankyou;
}
