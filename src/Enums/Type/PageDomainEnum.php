<?php

declare(strict_types=1);

namespace MarketoSDK\Enums\Type;

/**
 * Specifies type of hostname
 *
 * Used by:
 * - LandingPageDomain.Type
 */
enum PageDomainEnum: string
{
    case Domain = 'domain';
    case DomainAlias = 'domain-alias';
}
