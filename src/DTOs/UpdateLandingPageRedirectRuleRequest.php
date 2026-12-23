<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class UpdateLandingPageRedirectRuleRequest extends DTO
{
    public string $hostname;

    public RedirectFrom $redirectFrom;

    public RedirectTo $redirectTo;
}
