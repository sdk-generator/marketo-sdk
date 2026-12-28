<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;

final class ResponseOfIdentity extends DTO
{
    #[Required]
    public string $access_token;

    #[Required]
    public int $expires_in;

    #[Required]
    public string $scope;

    #[Wire('token_type')]
    public const string TOKEN_TYPE = 'bearer';
}
