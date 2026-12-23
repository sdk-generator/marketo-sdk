<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\TokenResponseTokens;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class TokenResponse extends DTO
{
    #[Required]
    public string $folder;

    public TokenResponseTokens $tokens;
}
