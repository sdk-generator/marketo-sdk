<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class LandingPageRedirectRule extends DTO
{
    #[Required]
    public string $createdAt;

    #[Required]
    public string $hostname;

    #[Required]
    public int $id;

    #[Required]
    public RedirectFrom $redirectFrom;

    #[Required]
    public string $redirectFromUrl;

    #[Required]
    public RedirectTo $redirectTo;

    #[Required]
    public string $redirectToUrl;

    #[Required]
    public string $updatedAt;
}
