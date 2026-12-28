<?php
declare(strict_types=1);

namespace MarketoSDK\Enums;

enum LandingPageDomainType: string
{
    case Domain = 'domain';
    case DomainAlias = 'domain-alias';
}
