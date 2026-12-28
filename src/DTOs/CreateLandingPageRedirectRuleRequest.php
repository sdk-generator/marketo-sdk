<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CreateLandingPageRedirectRuleRequest extends DTO
{
    #[Required]
    public string $hostname;

    #[Required]
    public RedirectFrom $redirectFrom;

    #[Required]
    public RedirectTo $redirectTo;
}
