<?php
declare(strict_types=1);

namespace MarketoSDK\Query;

use \MarketoSDK\Enums\Identity\Oauth\Token\Post\QueryGrantType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class IdentityUsingPOSTQuery extends QueryParams
{
    #[Required]
    public string $client_id;

    #[Required]
    public string $client_secret;

    #[Required]
    public QueryGrantType $grant_type;
}
