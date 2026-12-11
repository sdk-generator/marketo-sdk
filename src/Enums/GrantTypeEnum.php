<?php

declare(strict_types=1);

namespace MarketoSDK\Enums;

/**
 * Grant type
 *
 * Used by:
 * - IdentityRequest.Grant_type
 * - Identity.Oauth.Token.Get.Query.Grant_type
 */
enum GrantTypeEnum: string
{
    case ClientCredentials = 'client_credentials';
}
