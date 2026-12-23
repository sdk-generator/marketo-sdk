<?php
declare(strict_types=1);

namespace MarketoSDK\Enums\Identity\Oauth\Token\Post;

enum QueryGrantType: string
{
    case ClientCredentials = 'client_credentials';
}
