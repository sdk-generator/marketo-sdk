<?php
declare(strict_types=1);

namespace MarketoSDK\Query;

use \MarketoSDK\Enums\GrantType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class ClientIdClientSecretGrantTypeQuery extends QueryParams
{
    #[Required]
    public string $client_id;

    #[Required]
    public string $client_secret;

    #[Required]
    public GrantType $grant_type;
}
