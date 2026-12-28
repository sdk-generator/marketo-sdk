<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;

final class IdentityRequest extends DTO
{
    #[Required]
    public string $client_id;

    #[Required]
    public string $client_secret;

    #[Wire('grant_type')]
    public const string GRANT_TYPE = 'client_credentials';
}
