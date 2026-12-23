<?php
declare(strict_types=1);

namespace MarketoSDK\Query;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class GetProgramByNameUsingGETQuery extends QueryParams
{
    public bool $includeCosts;

    public bool $includeTags;

    #[Required]
    public string $name;
}
