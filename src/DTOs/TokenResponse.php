<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\TokenDTOArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class TokenResponse extends DTO
{
    #[Required]
    public string $folder;

    public TokenDTOArray $tokens;
}
