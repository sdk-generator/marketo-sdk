<?php
declare(strict_types=1);

namespace MarketoSDK\Query;

use \MarketoSDK\Enums\Identity\Oauth\Token\Get\QueryGrantType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class IdentityUsingGETQuery extends QueryParams
{
    #[Required]
    public string $client_id;

    #[Required]
    public string $client_secret;

    #[Required]
    public QueryGrantType $grant_type;
}
