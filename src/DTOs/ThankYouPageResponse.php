<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\ThankYouPageResponseThankYouList;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class ThankYouPageResponse extends DTO
{
    #[Format('int32')]
    public int $id;

    public ThankYouPageResponseThankYouList $thankYouList;
}
