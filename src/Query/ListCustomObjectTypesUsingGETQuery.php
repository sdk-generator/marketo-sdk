<?php
declare(strict_types=1);

namespace MarketoSDK\Query;

use \MarketoSDK\Collections\Strings;
use \MarketoSDK\Enums\State;
use \SDKRuntime\Request\QueryParams;

final class ListCustomObjectTypesUsingGETQuery extends QueryParams
{
    public Strings $names;

    public State $state;
}
