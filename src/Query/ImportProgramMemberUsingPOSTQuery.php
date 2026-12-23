<?php
declare(strict_types=1);

namespace MarketoSDK\Query;

use \MarketoSDK\Enums\Format2;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class ImportProgramMemberUsingPOSTQuery extends QueryParams
{
    #[Required]
    public Format2 $format;

    #[Required]
    public string $programMemberStatus;
}
