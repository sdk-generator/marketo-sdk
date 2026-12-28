<?php
declare(strict_types=1);

namespace MarketoSDK\Query\Identity\Oauth\Token;

use \MarketoSDK\Enums\IdentityRequestGrantType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class Post extends QueryParams
{
    #[Required]
    public string $client_id;

    #[Required]
    public string $client_secret;

    #[Required]
    public IdentityRequestGrantType $grant_type;
}
